@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <h1>Product List</h1>
    @if ($lastSearch)
        <div class="alert alert-info">Last search: {{ $lastSearch }}</div>
    @endif
    @include('partials.search')
    @if ($products->isEmpty())
        <div class="alert alert-warning" role="status">No products found.</div>
    @else
        @include('partials.product-grid', ['showCart' => true])
    @endif
@endsection

