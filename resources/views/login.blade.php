@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <section class="card auth-card mx-auto">
        <div class="card-body">
            <h1 class="text-center">Login</h1>
            <p class="text-muted text-center small mb-4">Login as admin or member.</p>
            <form action="{{ route('login') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="login">Email or Username</label>
                    <input class="form-control" id="login" name="login" value="{{ old('login') }}" autocomplete="username" maxlength="255" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Login</button>
            </form>
        </div>
    </section>
@endsection

