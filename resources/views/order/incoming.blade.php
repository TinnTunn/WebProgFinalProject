@extends('layout.master')

@section('title', __('messages.incoming_title'))

@section('konten')
<div class="col-12">

    @if (! $store)
        <div class="alert alert-warning">{{ __('messages.menu_no_store') }}</div>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="page-title">{{ __('messages.incoming_title') }}</h1>
                <span class="text-muted">{{ $store->name }} &middot; {{ $store->address }}, {{ $store->area }}</span>
            </div>

            <form action="/order/incoming" method="get" class="d-flex gap-2">
                <select name="status" class="form-select" aria-label="{{ __('messages.status') }}">
                    <option value="">{{ __('messages.all_status') }}</option>
                    @foreach (['menunggu', 'diambil', 'dibatalkan'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ __('messages.status_'.$s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-dark">{{ __('messages.filter') }}</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('messages.order_code') }}</th>
                        <th scope="col">{{ __('messages.buyer') }}</th>
                        <th scope="col">{{ __('messages.menu_name') }}</th>
                        <th scope="col">{{ __('messages.qty') }}</th>
                        <th scope="col">{{ __('messages.total') }}</th>
                        <th scope="col">{{ __('messages.pickup_time') }}</th>
                        <th scope="col">{{ __('messages.status') }}</th>
                        <th scope="col">{{ __('messages.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $o)
                        <tr>
                            <th scope="row" class="text-nowrap" style="letter-spacing: .05em;">{{ $o->code }}</th>
                            <td>
                                {{ $o->user->name }}
                                @if ($o->note)
                                    <div class="small text-muted">"{{ $o->note }}"</div>
                                @endif
                            </td>
                            <td>{{ $o->menu->name }}</td>
                            <td>{{ $o->qty }}</td>
                            <td class="text-nowrap fw-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td class="text-nowrap">{{ $o->menu->pickupWindow() }}</td>
                            <td class="status-{{ $o->status }}">{{ __('messages.status_'.$o->status) }}</td>
                            <td class="text-nowrap">
                                @if ($o->status == 'menunggu')
                                    <form action="/order/pickup/{{ $o->id }}" method="post" class="d-inline">
                                        @csrf
                                        @method('put')
                                        <button type="submit" class="btn btn-sm btn-primary">{{ __('messages.btn_pickup') }}</button>
                                    </form>
                                    <form action="/order/reject/{{ $o->id }}" method="post" class="d-inline"
                                        onsubmit="return confirm('{{ __('messages.confirm_cancel') }}')">
                                        @csrf
                                        @method('put')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.btn_cancel') }}</button>
                                    </form>
                                @else
                                    -
                                @endif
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
        <p class="small text-muted mt-3">{{ __('messages.seller_hint') }}</p>
    @endif

</div>
@endsection
