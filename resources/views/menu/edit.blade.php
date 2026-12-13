@extends('layout.master')

@section('title', __('messages.menu_edit'))

@section('konten')
<div class="col-12 col-lg-8 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.menu_edit') }}</h1>

    <form action="/menu/update" method="post" enctype="multipart/form-data" class="box p-4">
        @csrf
        @method('put')

        <input type="hidden" name="menu_id" value="{{ $menu->id }}">

        <label for="menu_name" class="form-label">{{ __('messages.menu_name') }}</label>
        <input type="text" name="menu_name" id="menu_name" value="{{ old('menu_name', $menu->name) }}"
            class="form-control @error('menu_name') is-invalid @enderror">
        @error('menu_name') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="menu_category" class="form-label mt-3">{{ __('messages.category') }}</label>
        <select name="menu_category" id="menu_category" class="form-select @error('menu_category') is-invalid @enderror">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" {{ old('menu_category', $menu->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('menu_category') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="row">
            <div class="col-12 col-md-6">
                <label for="menu_normal_price" class="form-label mt-3">{{ __('messages.normal_price') }} (Rp)</label>
                <input type="number" name="menu_normal_price" id="menu_normal_price" value="{{ old('menu_normal_price', $menu->normal_price) }}"
                    class="form-control @error('menu_normal_price') is-invalid @enderror">
                @error('menu_normal_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="menu_price" class="form-label mt-3">{{ __('messages.surplus_price') }} (Rp)</label>
                <input type="number" name="menu_price" id="menu_price" value="{{ old('menu_price', $menu->price) }}"
                    class="form-control @error('menu_price') is-invalid @enderror">
                @error('menu_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-4">
                <label for="menu_stock" class="form-label mt-3">{{ __('messages.stock') }} ({{ __('messages.portion') }})</label>
                <input type="number" name="menu_stock" id="menu_stock" value="{{ old('menu_stock', $menu->stock) }}"
                    class="form-control @error('menu_stock') is-invalid @enderror">
                @error('menu_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="menu_pickup_start" class="form-label mt-3">{{ __('messages.pickup_start') }}</label>
                <input type="datetime-local" name="menu_pickup_start" id="menu_pickup_start" value="{{ old('menu_pickup_start', $menu->pickup_start->format('Y-m-d\TH:i')) }}"
                    class="form-control @error('menu_pickup_start') is-invalid @enderror">
                @error('menu_pickup_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="menu_pickup_end" class="form-label mt-3">{{ __('messages.pickup_end') }}</label>
                <input type="datetime-local" name="menu_pickup_end" id="menu_pickup_end" value="{{ old('menu_pickup_end', $menu->pickup_end->format('Y-m-d\TH:i')) }}"
                    class="form-control @error('menu_pickup_end') is-invalid @enderror">
                @error('menu_pickup_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <p class="small text-muted mt-2 mb-0">{{ __('messages.pickup_hint') }}</p>

        <label for="menu_description" class="form-label mt-3">{{ __('messages.description') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
        <textarea name="menu_description" id="menu_description" rows="2"
            class="form-control @error('menu_description') is-invalid @enderror">{{ old('menu_description', $menu->description) }}</textarea>
        @error('menu_description') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label for="menu_photo" class="form-label mt-3">{{ __('messages.photo') }} <span class="text-muted small">({{ __('messages.photo_hint_edit') }})</span></label>
        <div class="photo-frame mb-2" id="menu_photo_preview">
            @if ($menu->photo)
                <div class="photo-bg" style="background-image: url('{{ $menu->photoUrl() }}')"></div>
                <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->name }}">
            @else
                {{ __('messages.no_photo') }}
            @endif
        </div>
        <input type="file" name="menu_photo" id="menu_photo" accept=".jpg,.jpeg,.png" data-preview="menu_photo_preview"
            class="form-control @error('menu_photo') is-invalid @enderror">
        @error('menu_photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ __('messages.btn_save') }}</button>
            <a href="/menu" class="btn btn-outline-secondary">{{ __('messages.btn_back') }}</a>
        </div>
    </form>
</div>
@endsection
