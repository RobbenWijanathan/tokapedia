@extends('layouts.app')
@section('title', 'Register')
@section('content')
    <section class="card auth-card register-card mx-auto">
        <div class="card-body">
            <h1 class="text-center">Register</h1>
            <p class="text-muted text-center small mb-4">Register for TokAPedia.</p>
            <form action="{{ route('register') }}" method="post">
                @csrf
                @include('partials.account-fields', ['account' => null])
                <button class="btn btn-primary w-100" type="submit">Register</button>
            </form>
        </div>
    </section>
@endsection

