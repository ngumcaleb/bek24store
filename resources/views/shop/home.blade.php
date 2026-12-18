@extends('layouts.shop')
@section('title', 'BEK24Store — Smart and Reliable')
@section('content')
<div class="simple-storefront">
    @if($featured->isNotEmpty() && !request('q') && !request('category'))
        <section class="simple-hero" data-hero-carousel aria-label="Featured products">
            <div class="hero-carousel-track">
                @foreach($featured as $index => $slide)
                    <article class="simple-hero-slide {{ $index === 0 ? 'is-active' : '' }}" style="--hero-product-image: url('{{ $slide->image_src }}')" data-hero-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                        <a class="simple-hero-image" href="{{ route('shop.products.show', $slide) }}" aria-label="View {{ $slide->name }}">
                            @if($slide->image_src)<img src="{{ $slide->image_src }}" alt="{{ $slide->name }}">@else<span>{{ $slide->category?->icon ?? '✳' }}</span>@endif
                        </a>
                        <div class="simple-hero-copy">
                            <span>BEK24STORE · {{ strtoupper($slide->category?->name ?? 'FEATURED PICK') }}</span>
                            <h1>{{ $slide->name }}</h1>
                            <p>{{ \Illuminate\Support\Str::limit($slide->description ?: 'Smart and reliable technology for everyday life.', 100) }}</p>
                            <form class="simple-hero-search" action="{{ route('shop.home') }}" data-product-search data-suggestions-url="{{ route('shop.search.suggestions') }}">
                                <div class="classic-search-field">
                                    <input type="search" name="q" placeholder="Search for a product..." autocomplete="off" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-expanded="false" aria-controls="hero-product-search-suggestions" data-search-input>
                                    <div class="search-suggestions" id="hero-product-search-suggestions-{{ $index }}" role="listbox" aria-label="Product suggestions" hidden></div>
                                    <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                                </div>
                            </form>
                            <a class="simple-featured-link" href="{{ route('shop.products.show', $slide) }}">View featured product <span>›</span></a>
                        </div>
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

    @if($featured->isNotEmpty() && !request('q') && !request('category'))
        <section class="simple-section" id="featured">
            <div class="simple-section-heading"><h2>Best Seller</h2><a href="#collection">View all</a></div>
            <div class="simple-product-grid simple-best-seller-track" data-product-carousel>
                @foreach($featured->take(8) as $product)
                    @include('shop.partials.simple-product-card', ['product' => $product])
                @endforeach
            </div>
            @if($featured->count() > 3)
                <div class="simple-product-arrows"><button type="button" data-product-prev aria-label="Previous products">‹</button><button type="button" data-product-next aria-label="Next products">›</button></div>
            @endif
        </section>
    @endif

    <section class="simple-section" id="collection">
        <div class="simple-section-heading">
            <h2>{{ request('q') ? 'Search results' : (request('category') ? ($categories->firstWhere('slug', request('category'))?->name ?? 'Products') : 'Recommended Products') }}</h2>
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
