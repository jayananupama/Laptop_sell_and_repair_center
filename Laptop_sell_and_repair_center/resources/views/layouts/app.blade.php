<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5faff">
    <title>@yield('title', 'Northstar Laptop Co.') | Northstar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="topline">Thoughtful tech, made simple <span>·</span> Free delivery on every laptop</div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand-mark" href="{{ route('home') }}"><span class="brand-icon"><i class="bi bi-laptop"></i></span><span>northstar<span class="brand-dot">.</span><small>TECH & REPAIR</small></span></a>
            <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><i class="bi bi-list"></i></button>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop', 'products.show') ? 'active' : '' }}">Shop</a>
                <a href="{{ route('home') }}#services">Repairs</a>
                <a href="{{ route('home') }}#about">Our story</a>
                @auth
                    <a href="{{ route('account') }}">My account</a>
                    @if (auth()->user()->role === 'admin')<a href="{{ route('admin.index') }}">Admin</a>@endif
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                @endauth
            </nav>
            <div class="nav-actions">
                @auth
                    <a class="cart-link" href="{{ route('cart.index') }}" aria-label="Shopping cart"><i class="bi bi-bag"></i><span>Cart</span><b>{{ auth()->user()->cartItems()->sum('quantity') }}</b></a>
                @else
                    <a class="cart-link" href="{{ route('login') }}" aria-label="Sign in to access cart"><i class="bi bi-bag"></i><span>Cart</span></a>
                @endauth
                @auth
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="nav-login" type="submit">Sign out</button></form>
                @else
                    <a class="nav-login" href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
        </div>
    </header>
    <main>
        @if (session('success') || session('error'))
            <div class="container flash-wrap"><div class="flash {{ session('error') ? 'flash-error' : '' }}" role="status">{{ session('success') ?? session('error') }}<button type="button" class="flash-close" aria-label="Dismiss">&times;</button></div></div>
        @endif
        @if ($errors->any())
            <div class="container flash-wrap"><div class="flash flash-error" role="alert"><strong>Please check the details below.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand"><a class="brand-mark brand-mark-light" href="{{ route('home') }}"><span class="brand-icon"><i class="bi bi-laptop"></i></span><span>northstar<span class="brand-dot">.</span><small>TECH & REPAIR</small></span></a><p>Better tech, longer life. A local team helping you find, care for, and get more from your next laptop.</p></div>
            <div><h3>Explore</h3><a href="{{ route('shop') }}">Shop laptops</a><a href="{{ route('home') }}#services">Repair services</a><a href="{{ route('home') }}#about">Why Northstar</a></div>
            <div><h3>Here to help</h3><a href="{{ route('home') }}#contact">Contact us</a><a href="{{ route('login') }}">Order tracking</a><span>Mon–Sat, 9am–6pm</span></div>
            <div><h3>Visit us</h3><span>42 Market Street</span><span>Bengaluru, Karnataka</span><a href="tel:+918001234567">+91 800 123 4567</a><a href="mailto:hello@northstar.example">hello@northstar.example</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} Northstar Laptop Co.</span><span>Made for the long run <i class="bi bi-heart"></i></span></div>
    </footer>
    <script>
        document.querySelector('.menu-toggle')?.addEventListener('click', function () {
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', String(!expanded));
            document.querySelector('.main-nav').classList.toggle('nav-open');
        });
        document.querySelector('.flash-close')?.addEventListener('click', function () { this.closest('.flash-wrap').remove(); });
    </script>
</body>
</html>
