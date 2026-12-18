<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — BEK24Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bek24store.css?v=6') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-responsive.css?v=1') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css?v=2') }}">
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand brand-light admin-brand" href="{{ route('admin.dashboard') }}"><img class="brand-logo-image" src="{{ asset('images/bek24store-logo.png') }}" alt=""><span>BEK24Store<small>STORE MANAGEMENT</small></span></a>
        <nav class="admin-nav" aria-label="Admin navigation">
        <div class="admin-label">WORKSPACE</div>
        <a class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>▦</span> Overview</a>
        <a class="admin-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><span>▧</span> Products</a>
        <a class="admin-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><span>◈</span> Categories</a>
        <a class="admin-link {{ request()->routeIs('admin.storefront.*') ? 'active' : '' }}" href="{{ route('admin.storefront.edit') }}"><span>▧</span> Storefront</a>
        </nav>
        <div class="admin-sidebar-bottom">
            <div class="admin-user"><div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div><b>{{ auth()->user()->name }}</b><small>Store administrator</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button title="Sign out">↗</button></form></div>
            <a class="back-store" href="{{ route('shop.home') }}">← View storefront</a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar"><div><span class="admin-top-note">BEK24STORE / {{ strtoupper(str_replace('.', ' / ', request()->route()?->getName() ?? 'ADMIN')) }}</span></div><a href="{{ route('shop.home') }}" target="_blank">View store ↗</a></header>
        <div class="admin-content-shell">
            <main class="admin-content">
                @unless(request()->routeIs('admin.products.index'))
                    <form class="admin-global-search" method="GET" action="{{ route('admin.products.index') }}">
                        <span aria-hidden="true">⌕</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search your products..." aria-label="Search products">
                        <button type="submit">Search</button>
                    </form>
                @endunless
                @if(session('success'))<div class="flash-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="flash-error">{{ $errors->first() }}</div>@endif @yield('content')
            </main>
            <aside class="admin-utility" aria-label="Workspace shortcuts">
                <div class="admin-utility-heading"><span>YOUR WORKSPACE</span><b>Quick access</b></div>
                <section class="admin-utility-card">
                    <a class="admin-utility-action" href="{{ route('admin.products.create') }}"><span class="utility-icon utility-blue">＋</span><span><b>Add a product</b><small>List a new item in your store</small></span><i>›</i></a>
                    <a class="admin-utility-action" href="{{ route('admin.products.index') }}"><span class="utility-icon utility-violet">▧</span><span><b>Manage products</b><small>Update prices, photos, and stock</small></span><i>›</i></a>
                    <a class="admin-utility-action" href="{{ route('admin.categories.index') }}"><span class="utility-icon utility-amber">◇</span><span><b>Manage categories</b><small>Keep your collection organized</small></span><i>›</i></a>
                    <a class="admin-utility-action" href="{{ route('admin.storefront.edit') }}"><span class="utility-icon utility-blue">▧</span><span><b>Storefront hero</b><small>Choose the homepage background image</small></span><i>›</i></a>
                </section>
                <section class="admin-store-preview">
                    <span>YOUR STOREFRONT</span>
                    <b>Smart and Reliable</b>
                    <p>See your live collection as customers see it.</p>
                    <a href="{{ route('shop.home') }}" target="_blank" rel="noopener">Open storefront <span>↗</span></a>
                </section>
                <section class="admin-utility-note"><span>BEK24STORE</span><p>One thoughtful update at a time keeps your store feeling fresh.</p></section>
            </aside>
        </div>
    </div>
</body>
</html>
