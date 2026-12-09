@extends('layouts.app')
@section('title', 'Update Product')
@section('content')
    <h1>Update Product</h1>
    <form method="post" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data" class="card card-body">
        @csrf
        @method('put')
        @include('products.form')
        <button class="btn btn-primary w-100" type="submit">Update Product</button>
    </form>
@endsection
