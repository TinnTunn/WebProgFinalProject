@extends('layout.master')

@section('title', __('messages.store_add'))

@section('konten')
<div class="col-12 col-lg-8 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.store_add') }}</h1>

    @if ($sellers->isEmpty())
        <div class="alert alert-info">{{ __('messages.no_seller_available') }} <a href="/user/create">{{ __('messages.user_add') }}</a></div>
    @endif

    <form action="/store/process" method="post" enctype="multipart/form-data" class="box p-4">
        @csrf
        @include('store.form', ['store' => null])

        <div class="d-flex gap-2 mt-4">
            <a href="/store" class="btn btn-outline-secondary">{{ __('messages.btn_back') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('messages.btn_save') }}</button>
        </div>
    </form>
</div>
@endsection
