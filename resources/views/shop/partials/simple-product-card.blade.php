<article class="simple-product-card">
    <a class="simple-product-image" href="{{ route('shop.products.show', $product) }}">
        @if($product->image_src)<img loading="lazy" src="{{ $product->image_src }}" alt="{{ $product->name }}">@else<span>{{ $product->category?->icon ?? '✳' }}</span>@endif
        @if($product->stock < 1)<span class="simple-product-badge is-sold-out">Sold out</span>@elseif($product->is_featured)<span class="simple-product-badge">Best seller</span>@endif
    </a>
    <div class="simple-product-info">
        <small>{{ $product->category?->name ?? 'BEK24Store' }}</small>
        <a class="simple-product-name" href="{{ route('shop.products.show', $product) }}">{{ $product->name }}</a>
        <strong>{{ number_format((float) $product->price, 0) }} <small>{{ config('shop.currency') }}</small></strong>
        <a class="simple-inquiry" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I’m interested in '.$product->name.'. Is it available?') }}"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Ask on WhatsApp</a>
    </div>
</article>
