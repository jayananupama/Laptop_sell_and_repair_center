<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\StorefrontController;
use App\Http\Middleware\AdminOnly;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/products/{product:slug}', [StorefrontController::class, 'product'])->name('products.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'place'])->name('checkout.place');
    Route::get('/repairs/book', [RepairController::class, 'create'])->name('repairs.create');
    Route::post('/repairs/book', [RepairController::class, 'store'])->name('repairs.store');
    Route::post('/repairs/track', [RepairController::class, 'track'])->name('repairs.track');
});

Route::post('/contact', function (Request $request) {
    ContactMessage::create($request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:255'],
        'subject' => ['required', 'string', 'max:180'],
        'message' => ['required', 'string', 'max:3000'],
    ]));

    return back()->with('success', 'Thanks for reaching out. We will be in touch soon.');
})->middleware('throttle:5,1')->name('contact.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/repairs', [AdminController::class, 'repairs'])->name('repairs');
    Route::get('/customers/create', [AdminController::class, 'createCustomer'])->name('customers.create');
    Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('customers.store');
    Route::get('/customers/{user}/edit', [AdminController::class, 'editCustomer'])->name('customers.edit');
    Route::put('/customers/{user}', [AdminController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/customers/{user}', [AdminController::class, 'deleteCustomer'])->name('customers.destroy');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('messages.destroy');
    Route::put('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::delete('/orders/{order}', [AdminController::class, 'deleteOrder'])->name('orders.destroy');
    Route::put('/repairs/{booking}', [AdminController::class, 'updateRepair'])->name('repairs.update');
    Route::delete('/repairs/{booking}', [AdminController::class, 'deleteRepair'])->name('repairs.destroy');
    Route::get('/{resource}', [AdminController::class, 'resource'])->whereIn('resource', ['products', 'brands', 'categories', 'services'])->name('resource');
    Route::get('/{resource}/create', [AdminController::class, 'create'])->whereIn('resource', ['products', 'brands', 'categories', 'services'])->name('create');
    Route::post('/{resource}', [AdminController::class, 'store'])->whereIn('resource', ['products', 'brands', 'categories', 'services'])->name('store');
    Route::get('/{resource}/{id}/edit', [AdminController::class, 'edit'])->whereIn('resource', ['products', 'brands', 'categories', 'services'])->whereNumber('id')->name('edit');
    Route::put('/{resource}/{id}', [AdminController::class, 'update'])->whereIn('resource', ['products', 'brands', 'categories', 'services'])->whereNumber('id')->name('update');
    Route::delete('/{resource}/{id}', [AdminController::class, 'destroy'])->whereIn('resource', ['products', 'brands', 'categories', 'services'])->whereNumber('id')->name('destroy');
});
