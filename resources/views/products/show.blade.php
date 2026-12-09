@extends('layouts.app')
@section('title', $product->name)
@section('content')
    <div class="row">
        <div class="col-md-5 mb-4">
            <img class="detail-image rounded" src="{{ $product->image_url }}" alt="{{ $product->name }}" width="600" height="600">
        </div>
        <div class="col-md-7">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">Category: {{ $product->category->name }}</p>
            <p class="detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p>Available stock: {{ $product->stock }}</p>
            <p class="product-description">{{ $product->description }}</p>
            @guest
                <a class="btn btn-primary" href="{{ route('login') }}">Login to Buy</a>
            @else
                @if (auth()->user()->role === 'Member')
                    <form action="{{ route('cart.store', $product->id) }}" method="post" class="quantity-form">
                        @csrf
                        <label class="visually-hidden" for="quantity">Quantity</label>
                        <input class="form-control" id="quantity" name="quantity" type="number" value="{{ old('quantity', 1) }}" min="1" max="{{ max(1, $product->stock) }}" step="1" @disabled($product->stock < 1)>
                        <button class="btn btn-primary" type="submit" @disabled($product->stock < 1)>{{ $product->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}</button>
                    </form>
                @endif
            @endguest
        </div>
    </div>
@endsection

