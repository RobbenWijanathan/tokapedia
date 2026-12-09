@extends('layouts.app')
@section('title', 'Search Product')
@section('content')
    <h1>Search Product</h1>
    @include('partials.search')
    @if ($keyword !== null)
        <p class="text-muted">Results for: <strong>{{ $keyword }}</strong></p>
        @if ($products->isEmpty())
            <div class="alert alert-warning" role="status">No products found.</div>
        @else
            @include('partials.product-grid')
        @endif
    @else
        <p class="text-muted">Enter a product name to search the collection.</p>
    @endif
@endsection

