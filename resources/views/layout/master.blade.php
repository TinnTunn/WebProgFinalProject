<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', __('messages.app_name')) - {{ __('messages.app_name') }}</title>
    @include('layout.bootstrap')
</head>
<body class="d-flex flex-column min-vh-100">

    @include('layout.navbar')

    <div class="container py-4 py-lg-5 flex-grow-1">
        @include('layout.alert')

        <div class="row">
            @yield('konten')
        </div>
    </div>

    <footer class="site-footer py-4 text-center small text-muted">
        {{ __('messages.app_name') }} &middot; {{ __('messages.tagline') }}
    </footer>

    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
