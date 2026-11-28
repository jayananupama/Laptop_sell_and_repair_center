<article class="product-card reveal">
    <a class="product-image" href="{{ route('products.show', $product->slug) }}">
        @if ($product->featured)<span class="product-badge">Bestseller</span>@endif
        <img src="{{ $product->image_url ?: 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $product->name }}" loading="lazy">
        <span class="product-arrow"><i class="bi bi-arrow-up-right"></i></span>
    </a>
    <div class="product-copy">
        <div class="product-brand">{{ $product->brand->name ?? 'Northstar pick' }}</div>
        <a class="product-name" href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        <p>{{ $product->processor }} <span>·</span> {{ $product->ram_gb }}GB RAM <span>·</span> {{ $product->storage_gb }}GB SSD</p>
        <div class="product-price-row"><strong>₹{{ number_format($product->price) }}</strong>
            @auth
                <form method="post" action="{{ route('cart.add', $product) }}">@csrf<button class="quick-add" aria-label="Add {{ $product->name }} to cart"><i class="bi bi-plus-lg"></i></button></form>
            @else
                <a class="quick-add" href="{{ route('login') }}" aria-label="Sign in to add {{ $product->name }} to cart"><i class="bi bi-plus-lg"></i></a>
            @endauth
        </div>
    </div>
</article>
