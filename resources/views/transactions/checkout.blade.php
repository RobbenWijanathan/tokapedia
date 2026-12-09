@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
    <h1>Checkout Page</h1>
    @include('transactions.items', ['items' => $carts, 'receipt' => false])
    <p class="my-4">Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
    <form action="{{ route('checkout.store') }}" method="post" class="card card-body">
        @csrf
        <div class="mb-3">
            <label for="shipping_address" class="form-label">Shipping Address</label>
            <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" maxlength="2000" required>{{ old('shipping_address', $account->address) }}</textarea>
        </div>
        <button class="btn btn-primary w-100" type="submit">Process Checkout</button>
    </form>
@endsection
