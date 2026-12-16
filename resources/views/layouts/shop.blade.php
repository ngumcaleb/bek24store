<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BEK24Store — Smart and Reliable')</title>
    <meta name="description" content="BEK24Store — Smart and Reliable technology, with personal help choosing your next device.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}?v=29">
    <link rel="stylesheet" href="{{ asset('css/mobile-header.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/search-suggestions.css') }}?v=3">
    <style>
        .classic-search-field{display:flex!important;flex:1 1 0%;width:100%;min-width:0;position:relative}
        .classic-search-field>input{flex:1 1 0%;width:100%;min-width:0}
        .classic-search-field>button{flex:0 0 39px}
        .search-suggestions{position:absolute;top:calc(100% + 5px);left:0;width:100%;z-index:80}
        .classic-whatsapp .whatsapp-icon{display:block;flex:0 0 18px;width:18px;height:18px;color:#25d366}
        @media(max-width:620px){.classic-search-field>button{flex-basis:40px}}
    </style>
</head>
<body class="storefront-body">
<div class="classic-topline"><div class="classic-wrap"><span>Welcome to BEK24Store</span><span>Smart and Reliable technology</span><span><a href="{{ route('shop.contact') }}">Customer support</a><b>·</b><a href="{{ route('login') }}">Admin sign in</a></span></div></div>
<header class="classic-header"><div class="classic-wrap classic-head-inner">
    <a class="classic-logo" href="{{ route('shop.home') }}"><img class="classic-logo-image" src="{{ asset('images/bek24store-logo.png') }}" alt=""><span>BEK24Store</span></a>
    <form class="classic-search" action="{{ route('shop.home') }}" data-product-search data-suggestions-url="{{ route('shop.search.suggestions') }}">
        <div class="classic-search-field">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search our collection..." autocomplete="off" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="product-search-suggestions" data-search-input>
            <div class="search-suggestions" id="product-search-suggestions" role="listbox" aria-label="Product suggestions" hidden></div>
            <button type="submit" aria-label="Search">⌕</button>
        </div>
    </form>
    <a class="classic-contact" href="{{ route('shop.contact') }}"><span>♧</span><span><small>Need a hand?</small><b>Talk to us</b></span></a>
    <a class="classic-whatsapp" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I would like help choosing a product.') }}"><svg class="whatsapp-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M20.52 3.48A11.79 11.79 0 0 0 12.1 0C5.47 0 .08 5.39.08 12.02c0 2.12.56 4.19 1.63 6.01L0 24l6.13-1.61a11.98 11.98 0 0 0 5.96 1.52h.01c6.63 0 12.02-5.39 12.02-12.02 0-3.21-1.25-6.23-3.6-8.41ZM12.1 21.88h-.01c-1.86 0-3.68-.5-5.27-1.45l-.38-.22-3.64.96.97-3.55-.25-.37a9.82 9.82 0 0 1-1.51-5.23C2.01 6.6 6.69 1.92 12.1 1.92c2.63 0 5.1 1.03 6.96 2.89a9.77 9.77 0 0 1 2.88 6.97c0 5.42-4.41 10.1-9.84 10.1Z"/><path fill="#fff" d="M17.07 14.02c-.27-.14-1.61-.8-1.86-.9-.25-.09-.43-.14-.61.14-.18.27-.7.9-.86 1.08-.16.18-.32.2-.59.07-.27-.14-1.15-.42-2.19-1.34-.81-.72-1.35-1.61-1.51-1.88-.16-.27-.02-.42.12-.56.12-.12.27-.32.41-.47.14-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.14-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.27s.98 2.63 1.11 2.81c.14.18 1.93 2.95 4.68 4.14.65.28 1.16.45 1.55.58.65.2 1.24.18 1.71.11.52-.08 1.61-.66 1.84-1.3.23-.65.23-1.2.16-1.31-.07-.11-.25-.18-.52-.32Z"/></svg><b>WhatsApp</b></a>
</div></header>
<nav class="classic-nav"><div class="classic-wrap classic-nav-inner"><a class="classic-home" href="{{ route('shop.home') }}">Home</a><a href="{{ route('shop.home') }}#collection">All products</a><a href="{{ route('shop.home') }}#featured">Featured</a>@foreach($categories ?? [] as $category)<a href="{{ route('shop.home', ['category' => $category->slug]) }}#collection">{{ $category->name }}</a>@endforeach<a class="nav-contact" href="{{ route('shop.contact') }}">Contact</a></div></nav>
<main>@yield('content')</main>
<footer class="classic-footer"><div class="classic-wrap footer-columns"><div class="footer-about"><a class="classic-logo footer-logo" href="{{ route('shop.home') }}"><img class="classic-logo-image" src="{{ asset('images/bek24store-logo.png') }}" alt=""><span>BEK24Store</span></a><p>Good technology should make everyday life better. We bring together useful devices, honest service, and personal support.</p><div class="footer-social"><a href="{{ route('shop.contact') }}">f</a><a href="{{ route('shop.contact') }}">◎</a><a href="{{ route('shop.contact') }}">◉</a></div></div><div><h4>Customer service</h4><a href="{{ route('shop.contact') }}">Contact us</a><a href="{{ route('shop.contact') }}">Product advice</a><a href="{{ route('shop.home') }}#collection">Browse products</a></div><div><h4>Explore BEK24Store</h4><a href="{{ route('shop.home') }}">Home</a><a href="{{ route('shop.home') }}#featured">Featured collection</a><a href="{{ route('login') }}">Admin sign in</a></div><div><h4>Get in touch</h4><p>Questions about a product? We’re happy to help you find the right fit.</p><a class="footer-whatsapp" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I have a question.') }}">Chat with us on WhatsApp ↗</a></div></div><div class="footer-legal"><div class="classic-wrap"><span>© {{ date('Y') }} BEK24Store. All rights reserved.</span><span>Considered tech, friendly service.</span></div></div></footer>
<script src="{{ asset('js/storefront.js') }}?v=2" defer></script>
<script src="{{ asset('js/product-search.js') }}?v=2" defer></script>
</body></html>
