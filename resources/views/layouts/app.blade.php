<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'VALOQ — Precision in Motion')</title>
    <meta name="description" content="VALOQ Automotive — engineered for the extraordinary.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230a0a0a'/%3E%3Ctext x='32' y='44' font-size='34' font-weight='800' text-anchor='middle' fill='%23007bff' font-family='Arial'%3EV%3C/text%3E%3C/svg%3E">
    <script>document.documentElement.classList.add('js')</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Orbitron:wght@800&family=Questrial&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/valoq.css') }}?v=1">
</head>
<body class="@yield('body-class')">
    <header class="site-header">
        <a href="{{ route('home') }}" class="logo" aria-label="VALOQ home">VALOQ</a>

        <button class="nav-toggle" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>

        <nav class="main-nav" aria-label="Main">
            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>HOME</a>
            <a href="{{ route('lineup') }}" @class(['active' => request()->routeIs('lineup', 'car.show')])>LINEUP</a>
            <a href="{{ route('store.index') }}" @class(['active' => request()->routeIs('store.*', 'cart.*', 'checkout.*', 'order.*')])>STORE</a>
            <a href="{{ route('configurator') }}" @class(['active' => request()->routeIs('configurator')])>CONFIGURATOR</a>
            <a href="{{ route('test-drive.create') }}" @class(['active' => request()->routeIs('test-drive.*')])>TEST DRIVE</a>
        </nav>

        <div class="header-tools">
            <a href="{{ route('cart.index') }}" class="icon-btn cart-btn" aria-label="Cart">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.5a2 2 0 0 0 2-1.5L20.5 8H6"/><circle cx="9.5" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg>
                @if($cartCount > 0)<span class="badge" id="cart-badge">{{ $cartCount }}</span>@endif
            </a>
            <button class="icon-btn search-btn" aria-label="Search" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg>
            </button>
        </div>

        <form class="search-bar" action="{{ route('lineup') }}" method="GET" role="search">
            <input type="search" name="q" placeholder="Search VALOQ models…" aria-label="Search models" autocomplete="off">
            <button type="submit" class="btn btn-primary btn-sm">SEARCH</button>
        </form>
    </header>

    <main>@yield('content')</main>

    <footer class="site-footer">
        <div class="footer-brand">
            <strong>VALOQ</strong>
            <span class="footer-links"><a href="#">ABOUT</a> <a href="#">PRIVACY</a> <a href="#">TERMS</a> <a href="#">CONTACT</a></span>
        </div>
        <span class="copy">© {{ date('Y') }} VALOQ AUTOMOTIVE</span>
    </footer>

    <script src="{{ asset('js/valoq.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
