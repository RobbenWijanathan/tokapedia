@extends('layouts.app')
@section('title', 'Page Not Found')
@section('content')
    <h1>Page Not Found</h1>
    <p>The requested page or record could not be found.</p>
    <a class="btn btn-primary" href="{{ route('home') }}">Back to Home</a>
@endsection
