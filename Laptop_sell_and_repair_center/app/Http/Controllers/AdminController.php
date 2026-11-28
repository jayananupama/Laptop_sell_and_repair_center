<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\RepairBooking;
use App\Models\RepairService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    private const RESOURCE_MODELS = [
        'products' => Product::class,
        'brands' => Brand::class,
        'categories' => Category::class,
        'services' => RepairService::class,
    ];

    public function index()
    {
        return view('admin.index', [
            'stats' => [
                'customers' => User::where('role', 'customer')->count(),
                'products' => Product::count(),
                'orders' => Order::count(),
                'repairs' => RepairBooking::count(),
                'sales' => Order::whereIn('status', ['placed', 'processing', 'shipped', 'delivered'])->sum('total'),
            ],
            'orders' => Order::with('user')->latest()->take(8)->get(),
            'bookings' => RepairBooking::with('user', 'service')->latest()->take(8)->get(),
            'customers' => User::where('role', 'customer')->latest()->take(8)->get(),
            'messages' => ContactMessage::latest()->take(8)->get(),
        ]);
    }

    public function orders()
    {
        return view('admin.operations', [
            'type' => 'orders',
            'rows' => Order::with('user', 'items')->latest()->paginate(20),
        ]);
    }

    public function repairs()
    {
        return view('admin.operations', [
            'type' => 'repairs',
            'rows' => RepairBooking::with('user', 'service')->latest()->paginate(20),
        ]);
    }

    public function resource(string $resource)
    {
        $model = $this->modelFor($resource);

        return view('admin.resource', [
            'resource' => $resource,
            'rows' => $model::latest()->paginate(15),
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(string $resource)
    {
        $this->modelFor($resource);

        return view('admin.form', [
            'resource' => $resource,
            'record' => null,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function edit(string $resource, int $id)
    {
        $record = $this->modelFor($resource)::findOrFail($id);

        return view('admin.form', [
            'resource' => $resource,
            'record' => $record,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $model = $this->modelFor($resource);
        $model::create($this->validatedData($request, $resource));

        return redirect()->route('admin.resource', $resource)->with('success', ucfirst($resource).' created.');
    }

    public function update(Request $request, string $resource, int $id)
    {
        $model = $this->modelFor($resource);
        $record = $model::findOrFail($id);
        $record->update($this->validatedData($request, $resource, $record->id));

        return redirect()->route('admin.resource', $resource)->with('success', ucfirst($resource).' updated.');
    }

    public function destroy(string $resource, int $id)
    {
        $record = $this->modelFor($resource)::findOrFail($id);
        if ($record instanceof Brand && $record->products()->exists()) {
            throw ValidationException::withMessages(['resource' => 'A brand with products cannot be deleted. Reassign or remove those products first.']);
        }
        if ($record instanceof Category && $record->products()->exists()) {
            throw ValidationException::withMessages(['resource' => 'A category with products cannot be deleted. Reassign or remove those products first.']);
        }
        if ($record instanceof RepairService && $record->bookings()->exists()) {
            throw ValidationException::withMessages(['resource' => 'A service with repair history cannot be deleted. Deactivate it instead.']);
        }
        $record->delete();

        return back()->with('success', ucfirst($resource).' deleted.');
    }

    public function customers()
    {
        return view('admin.resource', [
            'resource' => 'customers',
            'rows' => User::where('role', 'customer')->latest()->paginate(15),
            'brands' => collect(),
            'categories' => collect(),
        ]);
    }

    public function createCustomer()
    {
        return view('admin.customer-form', ['customer' => null]);
    }

    public function storeCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        $data['role'] = 'customer';
        User::create($data);

        return redirect()->route('admin.customers')->with('success', 'Customer created.');
    }

    public function editCustomer(User $user)
    {
        abort_if($user->role === 'admin', 404);

        return view('admin.customer-form', ['customer' => $user]);
    }

    public function updateCustomer(Request $request, User $user)
    {
        abort_if($user->role === 'admin', 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.customers')->with('success', 'Customer updated.');
    }

    public function deleteCustomer(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->delete();

        return back()->with('success', 'Customer and their account data removed.');
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['placed', 'processing', 'shipped', 'delivered', 'cancelled'])]]);
        $order->update($data);

        return back()->with('success', 'Order status updated.');
    }

    public function deleteOrder(Order $order)
    {
        $order->delete();

        return back()->with('success', 'Order removed.');
    }

    public function updateRepair(Request $request, RepairBooking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'received', 'diagnosing', 'repairing', 'completed', 'delivered'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);
        $booking->update($data);

        return back()->with('success', 'Repair booking updated.');
    }

    public function deleteRepair(RepairBooking $booking)
    {
        $booking->delete();

        return back()->with('success', 'Repair booking removed.');
    }

    public function messages()
    {
        return view('admin.messages', ['messages' => ContactMessage::latest()->paginate(20)]);
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();

        return back()->with('success', 'Message deleted.');
    }

    private function modelFor(string $resource): string
    {
        abort_unless(isset(self::RESOURCE_MODELS[$resource]), 404);

        return self::RESOURCE_MODELS[$resource];
    }

    private function validatedData(Request $request, string $resource, ?int $id = null): array
    {
        if (in_array($resource, ['brands', 'categories'], true)) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:120', Rule::unique($resource)->ignore($id)],
            ]);

            return ['name' => $data['name'], 'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(5))];
        }

        if ($resource === 'services') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:120', Rule::unique('repair_services')->ignore($id)],
                'description' => ['required', 'string', 'max:1000'],
                'starting_price' => ['required', 'numeric', 'min:0'],
                'turnaround_days' => ['required', 'integer', 'min:1', 'max:90'],
                'active' => ['nullable', 'boolean'],
            ]);
            $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
            $data['active'] = $request->boolean('active');

            return $data;
        }

        $data = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:3000'],
            'processor' => ['required', 'string', 'max:120'],
            'ram_gb' => ['required', 'integer', 'min:1', 'max:256'],
            'storage_gb' => ['required', 'integer', 'min:1', 'max:16000'],
            'display' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'featured' => ['nullable', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $data['featured'] = $request->boolean('featured');

        return $data;
    }
}
