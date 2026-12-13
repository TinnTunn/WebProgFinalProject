@extends('layout.master')

@section('title', __('messages.menu_title'))

@section('konten')
<div class="col-12">

    @if (! $store)
        <div class="alert alert-warning">{{ __('messages.menu_no_store') }}</div>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="page-title">{{ __('messages.menu_title') }}</h1>
                <span class="text-muted">{{ $store->name }} &middot; {{ $store->address }}, {{ $store->area }}</span>
            </div>
            <a href="/menu/create" class="btn btn-primary">+ {{ __('messages.menu_add') }}</a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">{{ __('messages.menu_name') }}</th>
                        <th scope="col">{{ __('messages.category') }}</th>
                        <th scope="col">{{ __('messages.price') }}</th>
                        <th scope="col">{{ __('messages.stock') }}</th>
                        <th scope="col">{{ __('messages.pickup_time') }}</th>
                        <th scope="col">{{ __('messages.status') }}</th>
                        <th scope="col">{{ __('messages.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $m)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="table-thumb">
                                        @if ($m->photo)
                                            <img src="{{ $m->photoUrl() }}" alt="{{ $m->name }}">
                                        @endif
                                    </div>
                                    <span class="fw-semibold">{{ $m->name }}</span>
                                </div>
                            </td>
                            <td>{{ $m->category->name }}</td>
                            <td class="text-nowrap">
                                Rp {{ number_format($m->price, 0, ',', '.') }}
                                <div class="small text-muted"><del>Rp {{ number_format($m->normal_price, 0, ',', '.') }}</del></div>
                            </td>
                            <td>{{ $m->stock }}</td>
                            <td class="text-nowrap">{{ $m->pickupWindow() }}<div class="small text-muted">{{ $m->pickup_end->format('d/m/Y') }}</div></td>
                            <td>
                                @if ($m->isAvailable())
                                    <span class="stock-ok">{{ __('messages.available') }}</span>
                                @elseif ($m->stock == 0)
                                    <span class="stock-out">{{ __('messages.sold_out') }}</span>
                                @else
                                    <span class="text-muted fw-bold">{{ __('messages.expired') }}</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="/menu/edit/{{ $m->id }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.btn_edit') }}</a>
                                <form action="/menu/delete/{{ $m->id }}" method="post" class="d-inline"
                                    onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.btn_delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">{{ __('messages.no_data') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
