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

    @include('layout.alert')

    <div class="container py-4 py-lg-5 flex-grow-1">

        <div class="row">
            @yield('konten')
        </div>
    </div>

    <footer class="site-footer py-4 text-center small text-muted">
        {{ __('messages.app_name') }} &middot; {{ __('messages.tagline') }}
    </footer>

    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.querySelectorAll('.bs-toast').forEach(function (el) {
            new bootstrap.Toast(el).show();
        });

        document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
            input.addEventListener('change', function () {
                var frame = document.getElementById(input.dataset.preview);
                var file = input.files[0];
                if (!frame || !file || !file.type.startsWith('image/')) {
                    return;
                }
                var url = URL.createObjectURL(file);
                var bg = document.createElement('div');
                bg.className = 'photo-bg';
                bg.style.backgroundImage = 'url(' + url + ')';
                var img = document.createElement('img');
                img.src = url;
                frame.innerHTML = '';
                frame.appendChild(bg);
                frame.appendChild(img);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
