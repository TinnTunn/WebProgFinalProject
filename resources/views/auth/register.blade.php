@extends('layout.master')

@section('title', __('messages.register_title'))

@section('konten')
<div class="col-12 col-md-7 col-lg-5 mx-auto">
    <div class="box">
        <div class="p-4 p-md-5">
            <img src="{{ asset('images/binusave-logo-full.png') }}" alt="{{ __('messages.app_name') }}" class="d-block mx-auto mb-4" style="max-width: 220px; width: 100%;">
            <h1 class="page-title mb-1" style="font-size: 1.4rem;">{{ __('messages.register_title') }}</h1>
            <p class="small text-muted">{{ __('messages.register_hint') }}</p>

            <form action="/register" method="post">
                @csrf

                <label for="name" class="form-label">{{ __('messages.name') }}</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="email" class="form-label mt-3">{{ __('messages.email') }}</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="phone" class="form-label mt-3">{{ __('messages.phone') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" inputmode="numeric"
                    class="form-control @error('phone') is-invalid @enderror">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="address" class="form-label mt-3">{{ __('messages.address') }}</label>
                <textarea name="address" id="address" rows="2" placeholder="{{ __('messages.address_placeholder') }}"
                    class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="password" class="form-label mt-3">{{ __('messages.password') }}</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="password_confirmation" class="form-label mt-3">{{ __('messages.password_confirmation') }}</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">

                <button type="submit" class="btn btn-primary w-100 mt-3">{{ __('messages.btn_register') }}</button>
            </form>

            <p class="small text-center mt-3 mb-0">
                {{ __('messages.have_account') }} <a href="/login">{{ __('messages.nav_login') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
