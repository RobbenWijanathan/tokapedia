@extends('layouts.app')
@section('title', 'Profile')
@section('content')
    <h1>Profile Page</h1>
    <form action="{{ route('profile.update') }}" method="post" class="card card-body">
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="role">Role</label>
            <input class="form-control" id="role" value="{{ $account->role }}" readonly>
        </div>
        @include('partials.account-fields')
        <div><button class="btn btn-primary" type="submit">Update Profile</button></div>
    </form>
@endsection
