@extends('layout.master')

@section('title', __('messages.category_edit'))

@section('konten')
<div class="col-12 col-md-8 col-lg-6 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.category_edit') }}</h1>

    <form action="/category/update" method="post" class="box p-4">
        @csrf
        @method('put')

        <input type="hidden" name="category_id" value="{{ $category->id }}">

        <label for="category_name" class="form-label">{{ __('messages.category_name') }}</label>
        <input type="text" name="category_name" id="category_name" value="{{ old('category_name', $category->name) }}"
            class="form-control @error('category_name') is-invalid @enderror">
        @error('category_name') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ __('messages.btn_save') }}</button>
            <a href="/category" class="btn btn-outline-secondary">{{ __('messages.btn_back') }}</a>
        </div>
    </form>
</div>
@endsection
