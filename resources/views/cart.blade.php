@extends('layouts.app')
@section('title', 'Cart')
@section('content')
    <h1>Cart Page</h1>
    @if ($carts->isEmpty())
        <div class="alert alert-warning" role="status">Cart is empty.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th scope="col">Product</th><th scope="col">Price</th><th scope="col">Quantity</th><th scope="col">Subtotal</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @foreach ($carts as $cart)
                        <tr>
                            <td>{{ $cart->product->name }}</td>
                            <td class="text-nowrap">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.update', $cart->id) }}" method="post" class="cart-quantity-form">
                                    @csrf
                                    @method('put')
                                    <label class="visually-hidden" for="quantity-{{ $cart->id }}">Quantity for {{ $cart->product->name }}</label>
                                    <input class="form-control form-control-sm" id="quantity-{{ $cart->id }}" name="quantity" type="number" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock + $cart->quantity }}" step="1" required>
                                    <button class="btn btn-outline-primary btn-sm" type="submit">Update</button>
                                </form>
                            </td>
                            <td class="text-nowrap">Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $cart->id) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <p class="mb-0">Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
            <a class="btn btn-primary" href="{{ route('checkout') }}">Checkout</a>
        </div>
    @endif
@endsection
