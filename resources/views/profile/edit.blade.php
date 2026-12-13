@extends('layout.master')

@section('title', __('messages.profile_title'))

@section('konten')
<div class="col-12 col-xl-10 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.profile_title') }}</h1>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="box p-4 text-center">
                <div class="profile-photo mx-auto mb-3">
                    @if ($user->avatar)
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                <div class="small text-muted mb-3">{{ __('messages.role_'.$user->role) }}</div>

                <div class="text-start border-top pt-3 small">
                    <div class="mb-2"><span class="text-muted d-block">{{ __('messages.email') }}</span>{{ $user->email }}</div>
                    <div class="mb-2"><span class="text-muted d-block">{{ __('messages.phone') }}</span>{{ $user->phone ?: '-' }}</div>
                    <div class="mb-2"><span class="text-muted d-block">{{ __('messages.address') }}</span>{{ $user->address ?: '-' }}</div>
                    <div><span class="text-muted d-block">{{ __('messages.member_since') }}</span>{{ $user->created_at->format('d/m/Y') }}</div>
                </div>

                @if ($user->avatar)
                    <form action="/profile/photo" method="post" class="mt-3">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">{{ __('messages.profile_photo_remove') }}</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            <form action="/profile/update" method="post" enctype="multipart/form-data" class="box p-4">
                @csrf
                @method('put')

                <h2 class="h5 fw-bold mb-3">{{ __('messages.profile_info') }}</h2>

                <label for="profile_photo" class="form-label">{{ __('messages.profile_photo') }} <span class="text-muted small">({{ __('messages.photo_hint') }})</span></label>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="profile-photo sm" id="profile_photo_preview">
                        @if ($user->avatar)
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <input type="file" name="profile_photo" id="profile_photo" accept=".jpg,.jpeg,.png" data-preview="profile_photo_preview"
                            class="form-control @error('profile_photo') is-invalid @enderror">
                        @error('profile_photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="profile_name" class="form-label">{{ __('messages.name') }}</label>
                        <input type="text" name="profile_name" id="profile_name" value="{{ old('profile_name', $user->name) }}"
                            class="form-control @error('profile_name') is-invalid @enderror">
                        @error('profile_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="profile_email" class="form-label">{{ __('messages.email') }}</label>
                        <input type="email" name="profile_email" id="profile_email" value="{{ old('profile_email', $user->email) }}"
                            class="form-control @error('profile_email') is-invalid @enderror">
                        @error('profile_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="profile_phone" class="form-label">{{ __('messages.phone') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                        <input type="text" name="profile_phone" id="profile_phone" value="{{ old('profile_phone', $user->phone) }}" inputmode="numeric"
                            class="form-control @error('profile_phone') is-invalid @enderror">
                        @error('profile_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="profile_address" class="form-label">{{ __('messages.address') }}</label>
                        <textarea name="profile_address" id="profile_address" rows="2" placeholder="{{ __('messages.address_placeholder') }}"
                            class="form-control @error('profile_address') is-invalid @enderror">{{ old('profile_address', $user->address) }}</textarea>
                        @error('profile_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">{{ __('messages.btn_save') }}</button>
            </form>

            <form action="/profile/password" method="post" class="box p-4">
                @csrf
                @method('put')

                <h2 class="h5 fw-bold mb-3">{{ __('messages.password_title') }}</h2>

                <label for="current_password" class="form-label">{{ __('messages.current_password') }}</label>
                <input type="password" name="current_password" id="current_password" autocomplete="current-password"
                    class="form-control @error('current_password') is-invalid @enderror">
                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div class="row g-3 mt-0">
                    <div class="col-12 col-md-6">
                        <label for="new_password" class="form-label">{{ __('messages.new_password') }}</label>
                        <input type="password" name="new_password" id="new_password" autocomplete="new-password"
                            class="form-control @error('new_password') is-invalid @enderror">
                        @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="new_password_confirmation" class="form-label">{{ __('messages.new_password_confirmation') }}</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" autocomplete="new-password" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-outline-primary mt-3">{{ __('messages.password_title') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
