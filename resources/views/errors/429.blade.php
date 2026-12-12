@extends('layout.master')

@section('title', '429')

@section('konten')
<div class="col-12 col-md-8 col-lg-6 mx-auto text-center py-5">
    <h1 class="display-4 fw-bold text-warning">429</h1>
    <p class="lead">{{ __('messages.error_429') }}</p>
    <a href="/" class="btn btn-primary">{{ __('messages.back_home') }}</a>
</div>
@endsection
