<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BEK24Store — Smart and reliable')</title>
    <meta name="description" content="BEK24Store — Smart and reliable technology for everyday life.">
    <link rel="preconnect" href="https://bluntgadgets.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Paytone+One&family=Unbounded:wght@200..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/search-suggestions.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/storefront-reference.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/product-sheet.css') }}?v=6">
    <link rel="stylesheet" href="{{ asset('css/reference-fonts.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/brand-colors.css') }}?v=7">
    <link rel="stylesheet" href="{{ asset('css/responsive-type.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/sticky-header.css') }}?v=10">
    <link rel="stylesheet" href="{{ asset('css/hero-fonts.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/store-footer.css') }}?v=4">
</head>
<body class="storefront-body {{ request()->routeIs('shop.home') ? 'storefront-home' : '' }}">
<header class="store-header">
    <div class="store-header-inner">
        <a class="store-logo" href="{{ route('shop.home') }}">
            <img src="{{ asset('images/bek24store-logo.png') }}" alt="">
            <span>Store</span>
        </a>
        <form class="store-search header-search" action="{{ route('shop.home') }}#collection" data-product-search data-suggestions-url="{{ route('shop.search.suggestions') }}">
            <div class="store-search-field">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search for any product here..." autocomplete="off" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="header-search-suggestions" data-search-input>
                <div class="search-suggestions" id="header-search-suggestions" role="listbox" aria-label="Product suggestions" hidden></div>
                <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
            </div>
        </form>
        <details class="store-more store-more-mobile">
            <summary><span class="more-desktop-label">More</span><span class="more-mobile-label">Categories</span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
            <div class="store-more-menu">
                <a href="{{ route('shop.home') }}#collection">All products</a>
                <a href="{{ route('shop.home') }}#featured">Featured</a>
                @foreach($categories ?? [] as $category)
                    <a class="more-category-link" href="{{ route('shop.home', ['category' => $category->slug]) }}#collection">{{ $category->name }}</a>
                @endforeach
                <a class="more-whatsapp" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I would like help choosing a product.') }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
            </div>
        </details>
    </div>
</header>
<nav class="store-nav" aria-label="Main navigation">
    <div class="store-nav-inner">
        <a href="{{ route('shop.home') }}#collection">All products</a>
        <a href="{{ route('shop.home') }}#featured">Featured</a>
        @foreach(($categories ?? collect())->take(3) as $category)
            <a href="{{ route('shop.home', ['category' => $category->slug]) }}#collection">{{ $category->name }}</a>
        @endforeach
        <details class="store-more store-more-desktop">
            <summary><span>More</span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
            <div class="store-more-menu">
                @foreach(($categories ?? collect())->skip(3) as $category)
                    <a href="{{ route('shop.home', ['category' => $category->slug]) }}#collection">{{ $category->name }}</a>
                @endforeach
            </div>
        </details>
        <a class="store-nav-whatsapp" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I would like help choosing a product.') }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
    </div>
</nav>

<main class="store-main">@yield('content')</main>

<footer class="store-footer">
    <div class="store-footer-inner">
        <div class="store-footer-main">
            <div class="store-footer-about">
                <a class="store-footer-brand" href="{{ route('shop.home') }}"><img src="{{ asset('images/bek24store-logo.png') }}" alt=""><span>Store</span></a>
                <p>Smart and reliable.</p>
                <small>Find what you need, or ask us before you choose.</small>
            </div>
            <nav class="store-footer-links" aria-label="Footer links">
                <a href="{{ route('shop.home') }}#collection">Shop products</a>
                <a href="{{ route('shop.home') }}#featured">Featured products</a>
                <a href="{{ route('login') }}">Admin sign in</a>
            </nav>
            <div class="store-footer-contact"><span>Need a hand?</span><a class="store-footer-whatsapp" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I have a question.') }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Chat with us</a></div>
        </div>
        <div class="store-footer-bottom">
            <span class="store-footer-copyright">© {{ now()->year }} BEK24Store. All rights reserved.</span>
            <a class="store-footer-credit" href="https://virdic.com" target="_blank" rel="noopener noreferrer" aria-label="Built by Virdic Technologies">
                <span>Built by</span><img src="{{ asset('images/virdic-logo.png') }}" alt="">
            </a>
        </div>
    </div>
</footer>

<div class="product-sheet-backdrop" data-product-sheet hidden>
    <section class="product-sheet" role="dialog" aria-modal="true" aria-labelledby="product-sheet-title" tabindex="-1">
        <div class="product-sheet-handle" aria-hidden="true"></div>
        <button class="product-sheet-close" type="button" data-product-sheet-close aria-label="Close product details"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        <div class="product-sheet-content">
            <div class="product-sheet-gallery"><img data-sheet-image src="" alt=""><div class="product-sheet-thumbnails" data-sheet-thumbnails></div></div>
            <div class="product-sheet-info"><small data-sheet-category></small><h2 id="product-sheet-title" data-sheet-title></h2><strong class="product-sheet-price"><span data-sheet-price></span> <small data-sheet-currency></small></strong><p class="product-sheet-description" data-sheet-description></p><span class="product-sheet-stock" data-sheet-stock></span><a class="product-sheet-whatsapp" data-sheet-whatsapp target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Ask about this product</a></div>
        </div>
        <section class="product-sheet-related" data-sheet-related hidden><h3>Related products</h3><div class="product-sheet-related-list" data-sheet-related-list></div></section>
    </section>
</div>

<script src="{{ asset('js/storefront.js') }}?v=9" defer></script>
<script src="{{ asset('js/product-search.js') }}?v=2" defer></script>
<script src="{{ asset('js/product-sheet.js') }}?v=4" defer></script>
</body>
</html>
