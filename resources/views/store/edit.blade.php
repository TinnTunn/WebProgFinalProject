@extends('layout.master')

@section('title', __('messages.store_edit'))

@section('konten')
<div class="col-12 col-lg-8 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.store_edit') }}</h1>

    <form action="/store/update" method="post" enctype="multipart/form-data" class="box p-4">
        @csrf
        @method('put')

        <input type="hidden" name="store_id" value="{{ $store->id }}">
        @include('store.form', ['store' => $store])

        <div class="d-flex gap-2 mt-4">
            <a href="/store" class="btn btn-outline-secondary">{{ __('messages.btn_back') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('messages.btn_save') }}</button>
        </div>
    </form>
</div>
@endsection
