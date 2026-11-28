@extends('layouts.app')
@section('title', ucfirst($resource))
@section('content')
<section class="admin-page"><div class="container">
    <div class="admin-heading"><div><div class="eyebrow"><a href="{{ route('admin.index') }}">Admin</a> / Manage</div><h1>{{ ucfirst($resource) }}<em>.</em></h1><p>Manage your {{ $resource }} and keep things in good shape.</p></div>
        @if ($resource === 'customers')<a class="button button-dark" href="{{ route('admin.customers.create') }}">Add customer <i class="bi bi-plus-lg"></i></a>@else<a class="button button-dark" href="{{ route('admin.create', $resource) }}">Add {{ rtrim($resource, 's') }} <i class="bi bi-plus-lg"></i></a>@endif
    </div>
    <nav class="admin-nav"><a href="{{ route('admin.index') }}">Overview</a><a class="{{ $resource === 'products' ? 'admin-nav-active' : '' }}" href="{{ route('admin.resource','products') }}">Products</a><a class="{{ $resource === 'categories' ? 'admin-nav-active' : '' }}" href="{{ route('admin.resource','categories') }}">Categories</a><a class="{{ $resource === 'brands' ? 'admin-nav-active' : '' }}" href="{{ route('admin.resource','brands') }}">Brands</a><a class="{{ $resource === 'services' ? 'admin-nav-active' : '' }}" href="{{ route('admin.resource','services') }}">Repair services</a><a class="{{ $resource === 'customers' ? 'admin-nav-active' : '' }}" href="{{ route('admin.customers') }}">Customers</a></nav>
    <section class="admin-panel"><div class="admin-table-wrap"><table class="admin-table resource-table">
        <thead><tr>
            @if ($resource === 'customers')<th>Customer</th><th>Phone</th><th>Joined</th><th>Action</th>
            @elseif ($resource === 'products')<th>Product</th><th>Brand</th><th>Price</th><th>Stock</th><th>Action</th>
            @elseif ($resource === 'services')<th>Service</th><th>Starting price</th><th>Turnaround</th><th>Status</th><th>Action</th>
            @else<th>{{ ucfirst(rtrim($resource, 's')) }}</th><th>Slug</th><th>Products</th><th>Action</th>@endif
        </tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
            @if ($resource === 'customers')
                <td>{{ $row->name }}<small>{{ $row->email }}</small></td><td>{{ $row->phone ?: '—' }}</td><td>{{ $row->created_at->format('M j, Y') }}</td>
                <td class="action-cell"><a href="{{ route('admin.customers.edit', $row) }}">Edit</a><form method="post" action="{{ route('admin.customers.destroy', $row) }}" onsubmit="return confirm('Remove this customer account?')">@csrf @method('DELETE')<button class="text-button remove-link">Delete</button></form></td>
            @elseif ($resource === 'products')
                <td>{{ $row->name }}<small>{{ $row->processor }} · {{ $row->ram_gb }}GB</small></td><td>{{ $row->brand->name }}</td><td>₹{{ number_format($row->price) }}</td><td>{{ $row->stock }}</td>
                <td class="action-cell"><a href="{{ route('admin.edit', [$resource, $row->id]) }}">Edit</a><form method="post" action="{{ route('admin.destroy', [$resource, $row->id]) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="text-button remove-link">Delete</button></form></td>
            @elseif ($resource === 'services')
                <td>{{ $row->name }}<small>{{ Str::limit($row->description, 70) }}</small></td><td>₹{{ number_format($row->starting_price) }}</td><td>{{ $row->turnaround_days }} days</td><td>{{ $row->active ? 'Active' : 'Hidden' }}</td>
                <td class="action-cell"><a href="{{ route('admin.edit', [$resource, $row->id]) }}">Edit</a><form method="post" action="{{ route('admin.destroy', [$resource, $row->id]) }}">@csrf @method('DELETE')<button class="text-button remove-link">Delete</button></form></td>
            @else
                <td>{{ $row->name }}</td><td>{{ $row->slug }}</td><td>{{ $row->products()->count() }}</td>
                <td class="action-cell"><a href="{{ route('admin.edit', [$resource, $row->id]) }}">Edit</a><form method="post" action="{{ route('admin.destroy', [$resource, $row->id]) }}">@csrf @method('DELETE')<button class="text-button remove-link">Delete</button></form></td>
            @endif
            </tr>
        @empty<tr><td colspan="5" class="empty-table">Nothing to see here yet. Add your first {{ rtrim($resource, 's') }}.</td></tr>@endforelse
        </tbody>
    </table></div><div class="pagination-wrap">{{ $rows->links() }}</div></section>
</div></section>
@endsection
