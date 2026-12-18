@extends('layouts.shop')
@section('title', 'BEK24Store &mdash; Smart and reliable')
@section('content')
@php($heroProduct = $featured->first() ?? $products->first())

@if(!request('q') && !request('category'))
    <section class="home-hero" aria-label="BEK24Store introduction">
        @if($heroProduct?->image_src)
            <img class="home-hero-image" src="{{ $heroProduct->image_src }}" alt="" fetchpriority="high">
        @endif
        <div class="home-hero-shade"></div>
        <div class="home-hero-content">
            <h1>Smart and reliable</h1>
            <form class="store-search hero-search" action="{{ route('shop.home') }}" data-product-search data-suggestions-url="{{ route('shop.search.suggestions') }}">
                <div class="store-search-field">
                    <input type="search" name="q" placeholder="Search for any product here..." autocomplete="off" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="hero-search-suggestions" data-search-input>
                    <div class="search-suggestions" id="hero-search-suggestions" role="listbox" aria-label="Product suggestions" hidden></div>
                    <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                </div>
            </form>
        </div>
    </section>
@else
    <div class="catalog-page-title"><h1>{{ request('q') ? 'Search results' : ($categories->firstWhere('slug', request('category'))?->name ?? 'Products') }}</h1></div>
@endif

<div class="catalog-container">
    @if(!request('q') && !request('category') && $featured->isNotEmpty())
        <section class="catalog-section best-sellers" id="featured">
            <div class="section-heading"><h2>Featured products</h2><a href="#collection">View all</a></div>
            <div class="best-seller-track" data-product-carousel>
                @foreach($featured->take(10) as $product)
                    @include('shop.partials.simple-product-card', ['product' => $product])
                @endforeach
            </div>
            @if($featured->count() > 3)
                <div class="carousel-arrows"><button type="button" data-product-prev aria-label="Previous products">&lsaquo;</button><button type="button" data-product-next aria-label="Next products">&rsaquo;</button></div>
            @endif
        </section>

        <section class="store-promo" data-picks-carousel aria-label="BEK24Store featured product adverts">
            @foreach($featured->take(6) as $product)
                <article class="store-promo-slide{{ $loop->first ? ' is-active' : '' }}" data-promo-slide data-product-modal data-product-related-url="{{ route('shop.products.related', $product) }}" data-product-name="{{ $product->name }}" data-product-price="{{ number_format((float) $product->price, 0) }}" data-product-currency="{{ config('shop.currency') }}" data-product-category="{{ $product->category?->name ?? 'BEK24Store' }}" data-product-description="{{ $product->description ?: 'A thoughtful pick for everyday life. Message our team for details, availability, and help choosing the right fit.' }}" data-product-stock="{{ $product->stock > 0 ? 'Available now' : 'Ask us about availability' }}" data-product-image="{{ $product->image_src }}" data-product-images="{{ $product->images->map(fn ($image) => $image->image_src)->filter()->prepend($product->image_src)->unique(fn ($image) => $image)->values()->toJson() }}" data-product-whatsapp="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I am interested in '.$product->name.'. Is it available?') }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                    <span class="store-promo-copy"><small>BEK24STORE PICKS</small><strong>{{ $product->name }}</strong><span>{{ $product->category?->name ?? 'Smart and reliable technology' }}</span><b class="store-promo-price">{{ number_format((float) $product->price, 0) }} {{ config('shop.currency') }}</b><button type="button" class="store-promo-discover" data-open-product-sheet>DISCOVER THIS PRODUCT <span aria-hidden="true">&rsaquo;</span></button></span>
                    @if($product->image_src)<img src="{{ $product->image_src }}" alt="{{ $product->name }}" loading="lazy">@endif
                </article>
            @endforeach
            @if($featured->count() > 1)
                <button type="button" class="store-promo-arrow store-promo-prev" data-promo-prev aria-label="Previous featured product">&lsaquo;</button>
                <button type="button" class="store-promo-arrow store-promo-next" data-promo-next aria-label="Next featured product">&rsaquo;</button>
                <div class="store-promo-dots" role="tablist" aria-label="Choose featured product">
                    @foreach($featured->take(6) as $product)<button type="button" data-promo-dot="{{ $loop->index }}" aria-label="Show {{ $product->name }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach
                </div>
            @endif
        </section>
    @endif

    <section class="catalog-section recommended" id="collection">
        <div class="section-heading">
            <h2>{{ request('q') ? 'Search results' : (request('category') ? ($categories->firstWhere('slug', request('category'))?->name ?? 'Products') : 'Recommended Products') }}</h2>
            <span>{{ $products->total() }} products</span>
        </div>
        <div class="store-product-grid">
            @forelse($products as $product)
                @include('shop.partials.simple-product-card', ['product' => $product])
            @empty
                <p class="empty-products">No products found. Try another search or browse all products.</p>
            @endforelse
        </div>
        @if($products->hasPages())<div class="store-pagination">{{ $products->links() }}</div>@endif
    </section>
</div>
@endsection
