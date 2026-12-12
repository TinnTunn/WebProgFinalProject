@extends('layout.master')

@section('title', __('messages.login_title'))

@section('konten')
<div class="col-12 col-md-6 col-lg-4 mx-auto">
    <div class="box">
        <div class="p-4 p-md-5">
            <img src="{{ asset('images/binusave-logo-full.png') }}" alt="{{ __('messages.app_name') }}" class="d-block mx-auto mb-4" style="max-width: 220px; width: 100%;">
            <h1 class="page-title mb-4" style="font-size: 1.4rem;">{{ __('messages.login_title') }}</h1>

            <form action="/login" method="post">
                @csrf

                <label for="email" class="form-label">{{ __('messages.email') }}</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="password" class="form-label mt-3">{{ __('messages.password') }}</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">{{ __('messages.remember') }}</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">{{ __('messages.btn_login') }}</button>
            </form>

            <p class="small text-center mt-3 mb-0">
                {{ __('messages.no_account') }} <a href="/register">{{ __('messages.nav_register') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
