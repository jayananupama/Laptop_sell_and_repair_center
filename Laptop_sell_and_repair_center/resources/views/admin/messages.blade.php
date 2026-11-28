@extends('layouts.app')
@section('title', 'Contact messages')
@section('content')
<section class="admin-page"><div class="container">
    <div class="admin-heading"><div><div class="eyebrow"><a href="{{ route('admin.index') }}">Admin</a> / Inbox</div><h1>Notes from <em>people.</em></h1><p>Messages sent through the storefront contact form.</p></div></div>
    <nav class="admin-nav"><a href="{{ route('admin.index') }}">Overview</a><a href="{{ route('admin.orders') }}">Orders</a><a href="{{ route('admin.repairs') }}">Repair bookings</a><a href="{{ route('admin.customers') }}">Customers</a><a class="admin-nav-active" href="{{ route('admin.messages') }}">Messages</a></nav>
    <div class="message-grid">
    @forelse ($messages as $message)
        <article class="message-card"><div class="message-card-heading"><span class="message-avatar">{{ Str::upper(Str::substr($message->name,0,1)) }}</span><div><strong>{{ $message->name }}</strong><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div><small>{{ $message->created_at->format('M j, Y') }}</small></div><h2>{{ $message->subject }}</h2><p>{{ $message->message }}</p><div class="message-actions"><a class="text-link" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">Reply <i class="bi bi-arrow-up-right"></i></a><form method="post" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="text-button remove-link">Delete</button></form></div></article>
    @empty<div class="empty-state">No messages in your inbox.</div>@endforelse
    </div><div class="pagination-wrap">{{ $messages->links() }}</div>
</div></section>
@endsection
