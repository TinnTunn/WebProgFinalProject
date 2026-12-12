@extends('layout.master')

@section('title', __('messages.store_title'))

@section('konten')
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <h1 class="page-title">{{ __('messages.store_title') }}</h1>
        <a href="/store/create" class="btn btn-primary">+ {{ __('messages.store_add') }}</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('messages.store_name') }}</th>
                    <th scope="col">{{ __('messages.address') }}</th>
                    <th scope="col">{{ __('messages.area') }}</th>
                    <th scope="col">{{ __('messages.seller') }}</th>
                    <th scope="col">{{ __('messages.menu_count') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stores as $s)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($s->logo)
                                    <img src="{{ asset('uploads/store/'.$s->logo) }}" alt="" class="store-logo">
                                @endif
                                <span class="fw-semibold">{{ $s->name }}</span>
                            </div>
                        </td>
                        <td>{{ $s->address }}<div><a href="{{ $s->mapsUrl() }}" target="_blank" rel="noopener" class="small">{{ __('messages.see_map') }}</a></div></td>
                        <td>{{ $s->area }}</td>
                        <td>{{ $s->user->name }}</td>
                        <td>{{ $s->menus_count }}</td>
                        <td class="text-nowrap">
                            <a href="/store/edit/{{ $s->id }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.btn_edit') }}</a>
                            <form action="/store/delete/{{ $s->id }}" method="post" class="d-inline"
                                onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.btn_delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">{{ __('messages.no_data') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
