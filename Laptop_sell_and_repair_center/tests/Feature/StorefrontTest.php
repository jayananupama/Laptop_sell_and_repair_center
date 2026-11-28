<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\RepairBooking;
use App\Models\RepairService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_and_filtered_shop_are_available(): void
    {
        $product = $this->makeProduct(['name' => 'ThinkPad Workmate']);

        $this->get(route('home'))->assertOk()->assertSee('Good tech.');
        $this->get(route('shop', ['q' => 'ThinkPad']))->assertOk()->assertSee($product->name);
        $this->get(route('products.show', $product->slug))->assertOk()->assertSee($product->processor);
    }

    public function test_customer_can_register_and_log_in(): void
    {
        $this->post(route('register.store'), [
            'name' => 'New customer',
            'email' => 'new-customer@example.test',
            'phone' => '+91 800 123 0000',
            'password' => 'A_secure_password',
            'password_confirmation' => 'A_secure_password',
        ])->assertRedirect(route('account'))
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'new-customer@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'A_secure_password',
        ])->assertRedirect(route('account'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_can_add_to_cart_and_place_an_order(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct(['stock' => 3, 'price' => 50000]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect(route('cart.index'));
        $this->actingAs($user)->get(route('cart.index'))->assertOk()->assertSee($product->name);
        $this->actingAs($user)->post(route('checkout.place'), [
            'shipping_name' => 'Taylor Customer',
            'shipping_phone' => '+91 800 123 0000',
            'shipping_address' => '42 Market Street, Bengaluru',
        ])->assertRedirect(route('account'));

        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total' => 100000]);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 1]);
        $this->assertDatabaseMissing('carts', ['user_id' => $user->id]);
    }

    public function test_customer_can_book_and_track_a_repair(): void
    {
        $user = User::factory()->create();
        $service = RepairService::create([
            'name' => 'Screen replacement',
            'slug' => 'screen-replacement',
            'description' => 'Screen repair service.',
            'starting_price' => 499,
            'turnaround_days' => 3,
            'active' => true,
        ]);

        $this->actingAs($user)->post(route('repairs.store'), [
            'repair_service_id' => $service->id,
            'customer_name' => $user->name,
            'phone' => '+91 800 123 0000',
            'email' => $user->email,
            'laptop_brand' => 'Lenovo',
            'laptop_model' => 'ThinkPad X1',
            'issue' => 'The display is cracked.',
            'booking_date' => now()->addDay()->toDateString(),
        ])->assertRedirect(route('account'));

        $booking = RepairBooking::firstOrFail();
        $this->actingAs($user)->post(route('repairs.track'), ['reference' => $booking->reference])
            ->assertOk()->assertSee($booking->reference)->assertSee('Pending');

        $otherCustomer = User::factory()->create();
        $this->actingAs($otherCustomer)->post(route('repairs.track'), ['reference' => $booking->reference])
            ->assertNotFound();
    }

    public function test_admin_routes_are_forbidden_to_customers(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_management_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.index'))->assertOk()->assertSee('Northstar operations');
        $this->actingAs($admin)->get(route('admin.resource', 'products'))->assertOk();
        $this->actingAs($admin)->get(route('admin.create', 'products'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders'))->assertOk()->assertSee('Order desk.');
        $this->actingAs($admin)->get(route('admin.repairs'))->assertOk()->assertSee('Repair desk.');
        $this->actingAs($admin)->get(route('admin.customers.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.messages'))->assertOk();
        $this->actingAs($admin)->post(route('admin.customers.store'), [
            'name' => 'Created Customer',
            'email' => 'created@example.test',
            'phone' => '+91 800 123 0000',
            'password' => 'A_secure_password',
        ])->assertRedirect(route('admin.customers'));
        $this->assertDatabaseHas('users', ['email' => 'created@example.test', 'role' => 'customer']);

        $brand = Brand::firstOrCreate(['slug' => 'test-brand'], ['name' => 'Test Brand']);
        $category = Category::firstOrCreate(['slug' => 'test-category'], ['name' => 'Test category']);
        $this->actingAs($admin)->post(route('admin.store', 'products'), [
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => 'Admin-created laptop',
            'description' => 'A product created from admin.',
            'processor' => 'Intel Core i5',
            'ram_gb' => 16,
            'storage_gb' => 512,
            'display' => '14-inch FHD',
            'price' => 75000,
            'stock' => 4,
            'featured' => 1,
        ])->assertRedirect(route('admin.resource', 'products'));
        $this->assertDatabaseHas('products', ['name' => 'Admin-created laptop', 'stock' => 4]);
    }

    private function makeProduct(array $attributes = []): Product
    {
        $brand = Brand::firstOrCreate(['slug' => 'lenovo'], ['name' => 'Lenovo']);
        $category = Category::firstOrCreate(['slug' => 'everyday-laptops'], ['name' => 'Everyday laptops']);
        $name = $attributes['name'] ?? 'Workmate laptop';

        return Product::create(array_merge([
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => $name,
            'slug' => str()->slug($name),
            'description' => 'A reliable everyday laptop.',
            'processor' => 'Intel Core i5',
            'ram_gb' => 16,
            'storage_gb' => 512,
            'display' => '14-inch FHD',
            'price' => 65000,
            'stock' => 5,
            'featured' => true,
        ], $attributes));
    }
}
