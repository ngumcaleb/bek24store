<article class="product-card">
    <a class="product-photo" href="{{ route('shop.products.show', $product) }}">
        @if($product->image_src)<img loading="lazy" src="{{ $product->image_src }}" alt="{{ $product->name }}">@else <div class="product-placeholder"><span>{{ $product->category?->icon ?? '✳' }}</span></div>@endif
        @if($product->is_featured)<span class="product-badge">CURATED PICK</span>@endif
    </a>
    <div class="product-info"><span class="product-category">{{ $product->category?->name ?? 'BEK24Store selection' }}</span><a class="product-name" href="{{ route('shop.products.show', $product) }}">{{ $product->name }}</a><div class="product-card-bottom"><strong>{{ number_format((float)$product->price, 0) }} <small>{{ config('shop.currency') }}</small></strong>
        <a class="quick-chat" target="_blank" rel="noopener" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I’m interested in '.$product->name.'. Is it available?') }}" aria-label="Ask about {{ $product->name }}">↗</a></div>
    </div>
</article>
