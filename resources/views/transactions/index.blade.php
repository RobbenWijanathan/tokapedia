@extends('layouts.app')
@section('title', 'Transaction History')
@section('content')
    <h1>Transaction History</h1>
    @if ($transactions->isEmpty())
        <div class="alert alert-warning" role="status">No transactions found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th scope="col">Transaction ID</th><th scope="col">Date</th><th scope="col">Total</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>
                            <td>{{ $transaction->transaction_date->format('Y-m-d') }}</td>
                            <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td><a class="btn btn-outline-primary btn-sm" href="{{ route('transactions.show', $transaction->id) }}">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
