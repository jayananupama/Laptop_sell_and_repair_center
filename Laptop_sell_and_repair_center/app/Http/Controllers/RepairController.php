<?php

namespace App\Http\Controllers;

use App\Models\RepairBooking;
use App\Models\RepairService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RepairController extends Controller
{
    public function create()
    {
        return view('repairs.create', ['services' => RepairService::where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'repair_service_id' => ['required', Rule::exists('repair_services', 'id')->where('active', true)],
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'laptop_brand' => ['required', 'string', 'max:80'],
            'laptop_model' => ['required', 'string', 'max:120'],
            'issue' => ['required', 'string', 'max:2000'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $booking = RepairBooking::create([
            ...$data,
            'user_id' => $request->user()->id,
            'reference' => 'FIX-'.Str::upper(Str::random(8)),
            'status' => 'pending',
        ]);

        return redirect()->route('account')->with('success', 'Repair booked. Your reference is '.$booking->reference.'.');
    }

    public function track(Request $request)
    {
        $request->validate(['reference' => ['required', 'string']]);
        $booking = $request->user()->repairBookings()
            ->with('service')
            ->where('reference', $request->input('reference'))
            ->firstOrFail();

        return view('repairs.status', compact('booking'));
    }
}
