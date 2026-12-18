@extends('layouts.shop')
@section('title', 'BEK24Store — Smart and Reliable')
@section('content')
<div class="simple-storefront">
    @if($featured->isNotEmpty() && !request('q') && !request('category'))
        <section class="simple-hero" data-hero-carousel aria-label="Featured products">
            <div class="hero-carousel-track">
                @foreach($featured as $index => $slide)
                    <article class="simple-hero-slide {{ $index === 0 ? 'is-active' : '' }}" data-hero-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                        <div class="simple-hero-copy">
                            <span>{{ strtoupper($slide->category?->name ?? 'FEATURED') }} · BEK24STORE PICK</span>
                            <h1>{{ $slide->name }}</h1>
                            <p>{{ \Illuminate\Support\Str::limit($slide->description ?: 'Smart and reliable technology for everyday life.', 110) }}</p>
                            <strong>{{ number_format((float) $slide->price, 0) }} <small>{{ config('shop.currency') }}</small></strong>
                            <a href="{{ route('shop.products.show', $slide) }}" class="simple-button">View product</a>
                        </div>
                        <a class="simple-hero-image" href="{{ route('shop.products.show', $slide) }}" aria-label="View {{ $slide->name }}">
                            @if($slide->image_src)<img src="{{ $slide->image_src }}" alt="{{ $slide->name }}">@else<span>{{ $slide->category?->icon ?? '✳' }}</span>@endif
                        </a>
                    </article>
                @endforeach
            </div>
            @if($featured->count() > 1)
                <div class="simple-hero-controls">
                    <button type="button" data-hero-prev aria-label="Previous featured product">‹</button>
                    <div class="simple-hero-dots">@foreach($featured as $index => $slide)<button type="button" data-hero-dot="{{ $index }}" aria-label="Show featured product {{ $index + 1 }}" aria-selected="{{ $index === 0 ? 'true' : 'false' }}" class="{{ $index === 0 ? 'is-active' : '' }}"></button>@endforeach</div>
                    <button type="button" data-hero-next aria-label="Next featured product">›</button>
                </div>
            @endif
        </section>
    @endif

    <nav class="simple-categories" aria-label="Shop by category">
        <a class="{{ !request('category') ? 'is-active' : '' }}" href="{{ route('shop.home') }}#collection">All products</a>
        @foreach($categories as $category)
            <a class="{{ request('category') === $category->slug ? 'is-active' : '' }}" href="{{ route('shop.home', ['category' => $category->slug]) }}#collection">{{ $category->name }}</a>
        @endforeach
    </nav>

    @if($featured->isNotEmpty() && !request('q') && !request('category'))
        <section class="simple-section" id="featured">
            <div class="simple-section-heading"><h2>Featured products</h2><a href="#collection">View all</a></div>
            <div class="simple-product-grid">
                @foreach($featured->take(8) as $product)
                    @include('shop.partials.simple-product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    <section class="simple-section" id="collection">
        <div class="simple-section-heading">
            <h2>{{ request('q') ? 'Search results' : (request('category') ? ($categories->firstWhere('slug', request('category'))?->name ?? 'Products') : 'All products') }}</h2>
            <span>{{ $products->total() }} products</span>
        </div>
        <div class="simple-product-grid">
            @forelse($products as $product)
                @include('shop.partials.simple-product-card', ['product' => $product])
            @empty
                <div class="simple-empty">No products found. Try another search or browse all products.</div>
            @endforelse
        </div>
        @if($products->hasPages())<div class="simple-pagination">{{ $products->links() }}</div>@endif
    </section>
</div>
@endsection
