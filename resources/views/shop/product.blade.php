@extends('layouts.shop')

@section('title', $product->name.' — BEK24Store')

@section('content')
@php($mainImage = $product->image_src ?? $product->images->first()?->image_src)
<div class="container product-page">
    <div class="breadcrumbs"><a href="{{ route('shop.home') }}">Home</a><span>/</span><a href="{{ route('shop.home', ['category' => $product->category?->slug]) }}">{{ $product->category?->name ?? 'Collection' }}</a><span>/</span><b>{{ $product->name }}</b></div>
    <div class="product-detail">
        <div class="detail-gallery">
            <div class="detail-image">@if($mainImage)<img data-gallery-main src="{{ $mainImage }}" alt="{{ $product->name }}">@else<span>{{ $product->category?->icon ?? '✳' }}</span>@endif</div>
            @if(($product->image_src ? 1 : 0) + $product->images->count() > 1)
                <div class="detail-image-thumbnails" aria-label="Product images">
                    @if($product->image_src)<button class="is-active" type="button" data-gallery-src="{{ $product->image_src }}" data-gallery-alt="{{ $product->name }}"><img src="{{ $product->image_src }}" alt=""></button>@endif
                    @foreach($product->images as $image)<button type="button" data-gallery-src="{{ $image->image_src }}" data-gallery-alt="{{ $product->name }} — view {{ $loop->iteration + 1 }}"><img src="{{ $image->image_src }}" alt=""></button>@endforeach
                </div>
            @endif
        </div>
        <div class="detail-copy">
            <span class="eyebrow">{{ $product->category?->name ?? 'BEK24STORE COLLECTION' }}</span>
            <h1>{{ $product->name }}</h1>
            <div class="detail-price">{{ number_format((float)$product->price, 0) }} <small>{{ config('shop.currency') }}</small></div>
            @if($product->compare_at_price)<p class="was-price">Previously {{ number_format((float)$product->compare_at_price, 0) }} {{ config('shop.currency') }}</p>@endif
            <p class="detail-description">{{ $product->description ?: 'A thoughtful pick for everyday life. Message our team for more details, availability, and help choosing the right fit.' }}</p>
            <div class="availability"><span></span> {{ $product->stock > 0 ? 'Available now' : 'Ask us about availability' }}</div>
            <a class="button button-whatsapp button-large" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I’m interested in '.$product->name.'. Is it available?') }}"><span>◉</span> Ask about this product on WhatsApp <b>↗</b></a>
            <div class="detail-assurance"><span>✦</span> Genuine products <span>·</span> Helpful humans <span>·</span> Easy to ask</div>
        </div>
    </div>
    @if($related->isNotEmpty())<section class="related-products"><div class="section-heading"><div><span class="eyebrow">YOU MAY ALSO LIKE</span><h2>More good <em>finds</em></h2></div><a class="text-link" href="{{ route('shop.home') }}">Shop all <span>→</span></a></div><div class="product-grid">@foreach($related as $product)@include('shop.partials.product-card', ['product' => $product])@endforeach</div></section>@endif
</div>
<script nonce="{{ request()->attributes->get('csp_nonce') }}">
document.querySelectorAll('[data-gallery-src]').forEach((thumbnail) => {
    thumbnail.addEventListener('click', () => {
        const main = document.querySelector('[data-gallery-main]');
        if (!main) return;
        main.src = thumbnail.dataset.gallerySrc;
        main.alt = thumbnail.dataset.galleryAlt;
        document.querySelectorAll('[data-gallery-src]').forEach((item) => item.classList.toggle('is-active', item === thumbnail));
    });
});
</script>
<style>
.detail-gallery{min-width:0}.detail-image-thumbnails{display:flex;gap:9px;flex-wrap:wrap;margin-top:12px}.detail-image-thumbnails button{width:66px;height:66px;padding:4px;border:1px solid #e2e7e6;border-radius:5px;background:#fff;cursor:pointer}.detail-image-thumbnails button.is-active{border-color:#0078fd;box-shadow:0 0 0 1px #0078fd}.detail-image-thumbnails img{width:100%;height:100%;object-fit:contain}.product-detail:has(.detail-image-thumbnails){align-items:start}@media(max-width:760px){.detail-image-thumbnails{gap:7px;margin-top:8px}.detail-image-thumbnails button{width:54px;height:54px}}
</style>
@endsection
