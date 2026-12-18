<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BEK24Store — Smart and Reliable')</title>
    <meta name="description" content="BEK24Store — Smart and Reliable technology, with personal help choosing your next device.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}?v=30">
    <link rel="stylesheet" href="{{ asset('css/mobile-header.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/search-suggestions.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/simple-storefront.css') }}?v=4">
    <style>
        .classic-search-field{display:flex!important;flex:1 1 0%;width:100%;min-width:0;position:relative}
        .classic-search-field>input{flex:1 1 0%;width:100%;min-width:0}
        .classic-search-field>button{flex:0 0 39px}
        .search-suggestions{position:absolute;top:calc(100% + 5px);left:0;width:100%;z-index:80}
        .classic-whatsapp .whatsapp-icon{display:block;flex:0 0 18px;width:18px;height:18px;color:#25d366;font-size:18px;line-height:1}
        .footer-social a{color:#fff}
        .footer-social i{font-size:13px;line-height:1}
        @media(max-width:620px){.classic-search-field>button{flex-basis:40px}}
    </style>
</head>
<body class="storefront-body {{ request()->routeIs('shop.home') ? 'storefront-home' : '' }}">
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
    <a class="classic-whatsapp" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I would like help choosing a product.') }}"><i class="fa-brands fa-whatsapp whatsapp-icon" aria-hidden="true"></i><b>WhatsApp</b></a>
</div></header>
<nav class="classic-nav"><div class="classic-wrap classic-nav-inner"><a href="{{ route('shop.home') }}#collection">All products</a><a href="{{ route('shop.home') }}#featured">Featured</a>@foreach($categories ?? [] as $category)<a href="{{ route('shop.home', ['category' => $category->slug]) }}#collection">{{ $category->name }}</a>@endforeach<a href="{{ route('shop.contact') }}">Contact</a></div></nav>
<main>@yield('content')</main>
<footer class="classic-footer"><div class="classic-wrap footer-columns"><div class="footer-about"><a class="classic-logo footer-logo" href="{{ route('shop.home') }}"><img class="classic-logo-image" src="{{ asset('images/bek24store-logo.png') }}" alt=""><span>BEK24Store</span></a><p>Good technology should make everyday life better. We bring together useful devices, honest service, and personal support.</p><div class="footer-social"><a href="{{ route('shop.contact') }}" aria-label="Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a><a href="{{ route('shop.contact') }}" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a><a target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I would like help choosing a product.') }}" aria-label="WhatsApp BEK24Store"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a></div></div><div><h4>Customer service</h4><a href="{{ route('shop.contact') }}">Contact us</a><a href="{{ route('shop.contact') }}">Product advice</a><a href="{{ route('shop.home') }}#collection">Browse products</a></div><div><h4>Explore BEK24Store</h4><a href="{{ route('shop.home') }}">Home</a><a href="{{ route('shop.home') }}#featured">Featured collection</a><a href="{{ route('login') }}">Admin sign in</a></div><div><h4>Get in touch</h4><p>Questions about a product? We’re happy to help you find the right fit.</p><a class="footer-whatsapp" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I have a question.') }}">Chat with us on WhatsApp ↗</a></div></div><div class="footer-legal"><div class="classic-wrap"><span>© {{ date('Y') }} BEK24Store. All rights reserved.</span><span>Considered tech, friendly service.</span></div></div></footer>
<script src="{{ asset('js/storefront.js') }}?v=3" defer></script>
<script src="{{ asset('js/product-search.js') }}?v=2" defer></script>
</body></html>
