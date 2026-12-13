@extends('layout.master')

@section('title', __('messages.user_edit'))

@section('konten')
<div class="col-12 col-lg-7 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.user_edit') }}</h1>

    <form action="/user/update" method="post" class="box p-4">
        @csrf
        @method('put')

        <input type="hidden" name="user_id" value="{{ $user->id }}">

        <label for="user_name" class="form-label">{{ __('messages.name') }}</label>
        <input type="text" name="user_name" id="user_name" value="{{ old('user_name', $user->name) }}"
            class="form-control @error('user_name') is-invalid @enderror">
        @error('user_name') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="user_email" class="form-label mt-3">{{ __('messages.email') }}</label>
        <input type="email" name="user_email" id="user_email" value="{{ old('user_email', $user->email) }}"
            class="form-control @error('user_email') is-invalid @enderror">
        @error('user_email') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="user_phone" class="form-label mt-3">{{ __('messages.phone') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
        <input type="text" name="user_phone" id="user_phone" value="{{ old('user_phone', $user->phone) }}" inputmode="numeric"
            class="form-control @error('user_phone') is-invalid @enderror">
        @error('user_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="user_address" class="form-label mt-3">{{ __('messages.address') }}</label>
        <textarea name="user_address" id="user_address" rows="2" placeholder="{{ __('messages.address_placeholder') }}"
            class="form-control @error('user_address') is-invalid @enderror">{{ old('user_address', $user->address) }}</textarea>
        @error('user_address') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="user_role" class="form-label mt-3">{{ __('messages.role') }}</label>
        <select name="user_role" id="user_role" class="form-select @error('user_role') is-invalid @enderror">
            @foreach (['pembeli', 'penjual', 'admin'] as $r)
                <option value="{{ $r }}" {{ old('user_role', $user->role) == $r ? 'selected' : '' }}>{{ __('messages.role_'.$r) }}</option>
            @endforeach
        </select>
        @error('user_role') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="user_password" class="form-label mt-3">{{ __('messages.password') }} <span class="text-muted small">({{ __('messages.password_hint_edit') }})</span></label>
        <input type="password" name="user_password" id="user_password"
            class="form-control @error('user_password') is-invalid @enderror">
        @error('user_password') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ __('messages.btn_save') }}</button>
            <a href="/user" class="btn btn-outline-secondary">{{ __('messages.btn_back') }}</a>
        </div>
    </form>
</div>
@endsection
