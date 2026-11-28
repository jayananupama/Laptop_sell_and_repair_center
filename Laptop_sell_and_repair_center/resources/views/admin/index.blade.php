@extends('layouts.app')
@section('title', 'Admin dashboard')
@section('content')
<section class="admin-page"><div class="container">
    <div class="admin-heading"><div><div class="eyebrow">Northstar operations</div><h1>Good morning, <em>{{ Str::before(auth()->user()->name, ' ') }}.</em></h1><p>A little overview of what's happening in your store.</p></div><a href="{{ route('home') }}" class="button button-outline">View storefront <i class="bi bi-arrow-up-right"></i></a></div>
    <nav class="admin-nav">
        <a class="admin-nav-active" href="{{ route('admin.index') }}">Overview</a><a href="{{ route('admin.resource', 'products') }}">Products</a><a href="{{ route('admin.resource', 'categories') }}">Categories</a><a href="{{ route('admin.resource', 'brands') }}">Brands</a><a href="{{ route('admin.resource', 'services') }}">Repair services</a><a href="{{ route('admin.customers') }}">Customers</a><a href="{{ route('admin.orders') }}">Orders</a><a href="{{ route('admin.repairs') }}">Repair bookings</a><a href="{{ route('admin.messages') }}">Messages</a>
    </nav>
    <div class="stat-grid"><article><span>Customers</span><strong>{{ number_format($stats['customers']) }}</strong><i class="bi bi-people"></i></article><article><span>Products</span><strong>{{ number_format($stats['products']) }}</strong><i class="bi bi-laptop"></i></article><article><span>Orders</span><strong>{{ number_format($stats['orders']) }}</strong><i class="bi bi-bag-check"></i></article><article><span>Repair bookings</span><strong>{{ number_format($stats['repairs']) }}</strong><i class="bi bi-tools"></i></article><article class="sales-stat"><span>Sales to date</span><strong>₹{{ number_format($stats['sales']) }}</strong><i class="bi bi-graph-up-arrow"></i></article></div>
    <div class="admin-columns">
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Recent orders</h2><a href="{{ route('admin.orders') }}">Manage all <i class="bi bi-arrow-right"></i></a></div><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Update</th></tr></thead><tbody>
        @forelse ($orders as $order)<tr><td>{{ $order->number }}<small>{{ $order->created_at->format('M j') }}</small></td><td>{{ $order->user->name }}</td><td>₹{{ number_format($order->total) }}</td><td><span class="status-pill">{{ ucfirst($order->status) }}</span></td><td><form class="inline-status" method="post" action="{{ route('admin.orders.update', $order) }}">@csrf @method('PUT')<select name="status" aria-label="Order status">@foreach (['placed','processing','shipped','delivered','cancelled'] as $status)<option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button title="Save status"><i class="bi bi-check2"></i></button></form></td></tr>
        @empty<tr><td colspan="5">No orders yet.</td></tr>@endforelse
        </tbody></table></div></section>
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Repair requests</h2><a href="{{ route('admin.repairs') }}">Manage all <i class="bi bi-arrow-right"></i></a></div><div class="repair-admin-list">
        @forelse ($bookings as $booking)<article><div><strong>{{ $booking->customer_name }}</strong><span>{{ $booking->reference }} · {{ $booking->service->name }}</span><small>{{ $booking->laptop_brand }} {{ $booking->laptop_model }}</small></div><form class="repair-status-form" method="post" action="{{ route('admin.repairs.update', $booking) }}">@csrf @method('PUT')<select name="status">@foreach (['pending','received','diagnosing','repairing','completed','delivered'] as $status)<option value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><input name="admin_note" value="{{ $booking->admin_note }}" placeholder="Customer update"><button class="button button-small" type="submit">Save</button></form></article>
        @empty<div class="account-empty">No repair requests yet.</div>@endforelse
        </div></section>
    </div>
    <div class="admin-columns admin-lower">
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Customers</h2><a href="{{ route('admin.customers') }}">Manage all <i class="bi bi-arrow-right"></i></a></div>
        @foreach ($customers as $customer)<div class="customer-row"><span class="customer-avatar">{{ Str::upper(Str::substr($customer->name, 0, 1)) }}</span><span><strong>{{ $customer->name }}</strong><small>{{ $customer->email }}</small></span><small>{{ $customer->created_at->format('M j, Y') }}</small></div>@endforeach
        </section>
        <section class="admin-panel"><div class="admin-panel-heading"><h2>New messages</h2><a href="{{ route('admin.messages') }}">View inbox <i class="bi bi-arrow-right"></i></a></div>
        @forelse ($messages as $message)<article class="message-preview"><strong>{{ $message->subject }}</strong><span>{{ $message->name }} · {{ $message->email }}</span><p>{{ Str::limit($message->message, 120) }}</p></article>@empty<div class="account-empty">Your inbox is quiet.</div>@endforelse
        </section>
    </div>
</div></section>
@endsection
