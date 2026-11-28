@extends('layouts.app')
@section('title', ($record ? 'Edit' : 'Add').' '.rtrim($resource, 's'))
@section('content')
@php($isProduct = $resource === 'products')
@php($isService = $resource === 'services')
<section class="admin-page"><div class="container"><div class="admin-heading"><div><div class="eyebrow"><a href="{{ route('admin.resource', $resource) }}">Manage {{ $resource }}</a> / {{ $record ? 'Edit' : 'New' }}</div><h1>{{ $record ? 'A few updates.' : 'Add something good.' }}</h1></div></div><form class="panel-form admin-edit-form" method="post" action="{{ $record ? route('admin.update', [$resource, $record->id]) : route('admin.store', $resource) }}">@csrf @if ($record)@method('PUT')@endif
@if ($isProduct)
<div class="form-pair"><label>Product name<input name="name" value="{{ old('name', $record?->name) }}" required maxlength="180"></label><label>Brand<select name="brand_id" required><option value="">Choose brand</option>@foreach ($brands as $brand)<option value="{{ $brand->id }}" @selected(old('brand_id', $record?->brand_id) == $brand->id)>{{ $brand->name }}</option>@endforeach</select></label></div>
<div class="form-pair"><label>Category<select name="category_id" required><option value="">Choose category</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $record?->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></label><label>Processor<input name="processor" value="{{ old('processor', $record?->processor) }}" required></label></div>
<div class="form-pair"><label>RAM (GB)<input type="number" name="ram_gb" min="1" value="{{ old('ram_gb', $record?->ram_gb) }}" required></label><label>Storage (GB)<input type="number" name="storage_gb" min="1" value="{{ old('storage_gb', $record?->storage_gb) }}" required></label></div>
<div class="form-pair"><label>Display<input name="display" value="{{ old('display', $record?->display) }}" placeholder="14-inch Full HD"></label><label>Price (INR)<input type="number" name="price" step="0.01" min="0" value="{{ old('price', $record?->price) }}" required></label></div>
<div class="form-pair"><label>Stock<input type="number" name="stock" min="0" value="{{ old('stock', $record?->stock ?? 1) }}" required></label><label>Image URL<input type="url" name="image_url" value="{{ old('image_url', $record?->image_url) }}"></label></div>
<label>Description<textarea name="description" rows="4" required>{{ old('description', $record?->description) }}</textarea></label><label class="remember-label"><input type="checkbox" name="featured" value="1" @checked(old('featured', $record?->featured))> Feature this product on the homepage</label>
@elseif ($isService)
<label>Service name<input name="name" value="{{ old('name', $record?->name) }}" required></label><label>Description<textarea name="description" rows="3" required>{{ old('description', $record?->description) }}</textarea></label><div class="form-pair"><label>Starting price (INR)<input name="starting_price" type="number" step="0.01" min="0" value="{{ old('starting_price', $record?->starting_price) }}" required></label><label>Turnaround (days)<input name="turnaround_days" type="number" min="1" max="90" value="{{ old('turnaround_days', $record?->turnaround_days ?? 3) }}" required></label></div><label class="remember-label"><input type="checkbox" name="active" value="1" @checked(old('active', $record?->active ?? true))> Show this service to customers</label>
@else
<label>{{ ucfirst(rtrim($resource, 's')) }} name<input name="name" value="{{ old('name', $record?->name) }}" required maxlength="120"></label>
@endif
<div class="form-actions"><button class="button button-dark" type="submit">{{ $record ? 'Save changes' : 'Create '.rtrim($resource, 's') }} <i class="bi bi-check2"></i></button><a class="button button-quiet" href="{{ route('admin.resource', $resource) }}">Cancel</a></div></form></div></section>
@endsection
