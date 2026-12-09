<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') | TokAPedia</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/brand/tokapedia-icon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('partials.navigation')
    <main id="main-content" class="container py-4">
        @include('partials.feedback')
        @yield('content')
    </main>
    <footer class="site-footer" aria-label="TokAPedia">
        <div class="container footer-content">
            <img src="{{ asset('assets/brand/tokapedia-logo.svg') }}" alt="TokAPedia" width="210" height="50">
            <p class="mb-0">&copy; {{ date('Y') }} TokAPedia</p>
        </div>
    </footer>
    <script src="{{ asset('assets/bootstrap/js/bootstrap5.bundle.min.js') }}"></script>
</body>
</html>

