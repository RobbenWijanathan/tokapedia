@extends('layouts.app')
@section('title', 'Transaction Receipt')
@section('content')
    <h1>Transaction Receipt</h1>
    <div class="card card-body mb-4 receipt-summary">
        <p>Transaction ID: <strong>{{ $transaction->id }}</strong></p>
        <p>Date: {{ $transaction->transaction_date->format('Y-m-d') }}</p>
        <p>Total: <strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></p>
        <p class="mb-0">Shipping Address: {{ $transaction->shipping_address }}</p>
    </div>
    @include('transactions.items', ['items' => $transaction->details, 'receipt' => true])
    <div class="d-flex flex-wrap gap-2 mt-3">
        <a class="btn btn-outline-primary" href="{{ route('transactions.index') }}">View History</a>
        <a class="btn btn-primary" href="{{ route('home') }}">Back to Home</a>
    </div>
@endsection
