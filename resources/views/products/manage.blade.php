@extends('layouts.app')
@section('title', 'Manage Product')
@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
        <h1 class="mb-0">Manage Product</h1>
        <a class="btn btn-primary btn-sm" href="{{ route('products.create') }}">Create Product</a>
    </div>
    @if ($products->isEmpty())
        <div class="alert alert-warning" role="status">No products found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th scope="col">ID</th><th scope="col">Name</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Stock</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td class="text-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><a class="btn btn-outline-primary btn-sm" href="{{ route('products.edit', $product->id) }}">Update</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
