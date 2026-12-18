<article class="store-product-card" data-product-modal data-product-related-url="{{ route('shop.products.related', $product) }}" data-product-name="{{ $product->name }}" data-product-price="{{ number_format((float) $product->price, 0) }}" data-product-currency="{{ config('shop.currency') }}" data-product-category="{{ $product->category?->name ?? 'BEK24Store' }}" data-product-description="{{ $product->description ?: 'A thoughtful pick for everyday life. Message our team for details, availability, and help choosing the right fit.' }}" data-product-stock="{{ $product->stock > 0 ? 'Available now' : 'Ask us about availability' }}" data-product-image="{{ $product->image_src }}" data-product-images="{{ $product->images->map(fn ($image) => $image->image_src)->filter()->prepend($product->image_src)->unique(fn ($image) => $image)->values()->toJson() }}" data-product-whatsapp="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I am interested in '.$product->name.'. Is it available?') }}">
    <a class="store-product-photo" href="{{ route('shop.products.show', $product) }}">
        @if($product->image_src)
            <img src="{{ $product->image_src }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="product-image-fallback">{{ $product->category?->icon ?? '✳' }}</span>
        @endif
        @if($product->stock < 1)
            <span class="product-badge badge-sold-out">Sold out</span>
        @elseif($product->is_featured)
            <span class="product-badge badge-featured">Best Seller</span>
        @endif
    </a>
    <div class="store-product-info">
        <small>{{ $product->category?->name ?? 'BEK24Store' }}</small>
        <div class="store-product-rating" aria-hidden="true"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <a class="store-product-name" href="{{ route('shop.products.show', $product) }}">{{ $product->name }}</a>
        <strong>{{ number_format((float) $product->price, 0) }} <small>{{ config('shop.currency') }}</small></strong>
    </div>
</article>
