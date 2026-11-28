@extends('layouts.app')
@section('title', $mode === 'login' ? 'Welcome back' : 'Create your account')
@section('content')
<section class="auth-wrap"><div class="auth-card"><div class="eyebrow">Northstar, made personal</div><h1>{{ $mode === 'login' ? 'Welcome back.' : 'Good to have you.' }}</h1><p>{{ $mode === 'login' ? 'Sign in to pick up where you left off.' : 'Create an account to shop, book repairs, and track your orders.' }}</p>
<form method="post" action="{{ $mode === 'login' ? route('login.store') : route('register.store') }}">@csrf
    @if ($mode === 'register')<label>Full name<input name="name" autocomplete="name" value="{{ old('name') }}" required autofocus></label>@endif
    <label>Email address<input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required {{ $mode === 'login' ? 'autofocus' : '' }}></label>
    @if ($mode === 'register')<label>Phone number <span class="optional">(optional)</span><input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}"></label>@endif
    <label>Password<input name="password" type="password" autocomplete="{{ $mode === 'login' ? 'current-password' : 'new-password' }}" required minlength="{{ $mode === 'login' ? 1 : 8 }}"></label>
    @if ($mode === 'register')<label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required minlength="8"></label>@endif
    @if ($mode === 'login')<label class="remember-label"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>@endif
    <button class="button button-dark auth-submit" type="submit">{{ $mode === 'login' ? 'Sign in' : 'Create my account' }} <i class="bi bi-arrow-right"></i></button>
</form><div class="auth-switch">{{ $mode === 'login' ? 'New to Northstar?' : 'Already have an account?' }} <a href="{{ $mode === 'login' ? route('register') : route('login') }}">{{ $mode === 'login' ? 'Create an account' : 'Sign in' }}</a></div></div></section>
@endsection
