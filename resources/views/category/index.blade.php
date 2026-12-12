@extends('layout.master')

@section('title', __('messages.category_title'))

@section('konten')
<div class="col-12 col-lg-8">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="page-title">{{ __('messages.category_title') }}</h1>
        <a href="/category/create" class="btn btn-primary">+ {{ __('messages.category_add') }}</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('messages.category_name') }}</th>
                    <th scope="col">{{ __('messages.menu_count') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $c)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->menus_count }}</td>
                        <td class="text-nowrap">
                            <a href="/category/edit/{{ $c->id }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.btn_edit') }}</a>
                            <form action="/category/delete/{{ $c->id }}" method="post" class="d-inline"
                                onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.btn_delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
