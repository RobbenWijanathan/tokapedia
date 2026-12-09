@extends('layouts.app')
@section('title', 'Manage Category')
@section('content')
    <h1>Manage Category</h1>
    <div class="row">
        <div class="col-md-4 mb-4">
            <form action="{{ route('categories.store') }}" method="post" class="card card-body">
                @csrf
                <h2 class="h5">Create Category</h2>
                <div class="mb-3">
                    <label class="form-label" for="category-name">Category Name</label>
                    <input class="form-control" id="category-name" name="name" value="{{ old('name') }}" maxlength="255" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Save</button>
            </form>
        </div>
        <div class="col-md-8">
            <section class="card card-body">
                <h2 class="h5">Category List</h2>
                @if ($categories->isEmpty())
                    <div class="alert alert-warning mb-0" role="status">No categories found.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead><tr><th scope="col">ID</th><th scope="col">Name</th><th scope="col">Update Name</th></tr></thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $category->id }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>
                                            <form action="{{ route('categories.update', $category->id) }}" method="post" class="category-form">
                                                @csrf
                                                @method('put')
                                                <label class="visually-hidden" for="name-{{ $category->id }}">New name for {{ $category->name }}</label>
                                                <input class="form-control form-control-sm" id="name-{{ $category->id }}" name="name" value="{{ $category->name }}" maxlength="255" required>
                                                <button class="btn btn-outline-primary btn-sm" type="submit">Save</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
