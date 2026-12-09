@extends('layouts.app')
@section('title', 'Create Product')
@section('content')
    <h1>Create Product</h1>
    <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data" class="card card-body">
        @csrf
        @include('products.form', ['product' => null])
        <button class="btn btn-primary w-100" type="submit">Save Product</button>
    </form>
@endsection
