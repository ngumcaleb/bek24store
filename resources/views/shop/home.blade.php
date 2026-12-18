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

        @if($featured->get(1)?->image_src)
            <a class="store-promo" href="{{ route('shop.products.show', $featured->get(1)) }}">
                <span class="store-promo-copy"><small>BEK24STORE PICKS</small><strong>Find your next favorite.</strong><span>Good technology. Helpful people. <b>&rsaquo;</b></span></span>
                <img src="{{ $featured->get(1)->image_src }}" alt="{{ $featured->get(1)->name }}" loading="lazy">
            </a>
        @endif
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
