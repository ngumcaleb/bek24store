<article class="store-product-card">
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
        <a class="store-product-name" href="{{ route('shop.products.show', $product) }}">{{ $product->name }}</a>
        <strong>{{ number_format((float) $product->price, 0) }} <small>{{ config('shop.currency') }}</small></strong>
    </div>
</article>
