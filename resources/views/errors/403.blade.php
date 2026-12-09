@extends('layouts.app')
@section('title', 'Access Denied')
@section('content')
    <h1>Access Denied</h1>
    <p>This page is not available for your role.</p>
    <a class="btn btn-primary" href="{{ route('home') }}">Back to Home</a>
@endsection
