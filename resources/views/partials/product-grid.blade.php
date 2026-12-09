<div class="row">
    @foreach ($products as $product)
        <div class="col-12 col-sm-6 col-lg-3 mb-4">
            <article class="card product-card h-100">
                <img class="card-img-top product-image" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="400" height="400">
                <div class="card-body d-flex flex-column p-3">
                    <h2 class="product-name">{{ $product->name }}</h2>
                    <p class="text-muted small mb-2">{{ $product->category->name }}</p>
                    <p class="fw-bold mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="small mb-3">Stock: {{ $product->stock }}</p>
                    <div class="mt-auto">
                        <a class="btn btn-outline-primary btn-sm w-100" href="{{ route('products.show', $product->id) }}">Detail</a>
                        @if (($showCart ?? false) && auth()->user()?->role === 'Member')
                            <form class="mt-2" method="post" action="{{ route('cart.store', $product->id) }}">
                                @csrf
                                <button class="btn btn-primary btn-sm w-100" type="submit" @disabled($product->stock < 1)>{{ $product->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    @endforeach
</div>

