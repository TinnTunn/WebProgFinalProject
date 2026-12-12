@extends('layout.master')

@section('title', __('messages.my_orders_title'))

@section('konten')
<div class="col-12">
    <h1 class="page-title mb-1">{{ __('messages.my_orders_title') }}</h1>
    <p class="text-muted mb-4">{{ __('messages.pickup_info') }}</p>

    @if (session('new_code'))
        <div class="box p-4 mb-4 text-center mx-auto" style="max-width: 520px;">
            <span class="success-icon mb-2">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
            </span>
            <h2 class="h4 fw-bold mb-1">{{ __('messages.order_created') }}</h2>
            <p class="text-muted small mb-3">{{ __('messages.show_code') }}</p>
            <div class="code-box">
                <div class="small fw-bold text-blue" style="letter-spacing: .1em;">{{ __('messages.pickup_code') }}</div>
                <div class="code">{{ session('new_code') }}</div>
            </div>
        </div>
    @endif

    <div class="d-md-none d-flex flex-column gap-3">
        @forelse ($orders as $o)
            <div class="order-card">
                <div class="status-bar status-{{ $o->status }}">{{ __('messages.status_'.$o->status) }}</div>
                <div class="p-3 d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-bold">{{ $o->menu->name }}</div>
                            <div class="small text-muted">{{ $o->qty }} {{ __('messages.portion') }} &middot; {{ $o->code }}</div>
                        </div>
                        <div class="fw-bold text-nowrap">Rp {{ number_format($o->total, 0, ',', '.') }}</div>
                    </div>
                    <div class="info-tile">
                        <small>{{ __('messages.pickup_location') }}</small>
                        <strong class="d-block" style="white-space: normal;">{{ $o->menu->store->name }}</strong>
                        <span class="small text-muted">{{ $o->menu->store->address }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small">
                        <span class="text-muted">{{ __('messages.pickup_time') }}: <strong class="text-dark">{{ $o->menu->pickupWindow() }}</strong></span>
                        <a href="{{ $o->menu->store->mapsUrl() }}" target="_blank" rel="noopener">{{ __('messages.directions') }}</a>
                    </div>
                    @if ($o->status == 'menunggu')
                        <form action="/order/cancel/{{ $o->id }}" method="post"
                            onsubmit="return confirm('{{ __('messages.confirm_cancel') }}')">
                            @csrf
                            @method('put')
                            <button type="submit" class="btn btn-outline-danger w-100">{{ __('messages.btn_cancel') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="box p-5 text-center text-muted">{{ __('messages.no_data') }}</div>
        @endforelse
    </div>

    <div class="table-wrap d-none d-md-block">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">{{ __('messages.order_code') }}</th>
                    <th scope="col">{{ __('messages.menu_name') }}</th>
                    <th scope="col">{{ __('messages.pickup_location') }}</th>
                    <th scope="col">{{ __('messages.pickup_time') }}</th>
                    <th scope="col">{{ __('messages.total') }}</th>
                    <th scope="col">{{ __('messages.status') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <th scope="row" class="text-nowrap" style="letter-spacing: .05em;">{{ $o->code }}</th>
                        <td>{{ $o->menu->name }}<div class="small text-muted">{{ $o->qty }} {{ __('messages.portion') }}</div></td>
                        <td>
                            {{ $o->menu->store->name }}
                            <div class="small text-muted">{{ $o->menu->store->address }}</div>
                            <a href="{{ $o->menu->store->mapsUrl() }}" target="_blank" rel="noopener" class="small">{{ __('messages.directions') }}</a>
                        </td>
                        <td class="text-nowrap">{{ $o->menu->pickupWindow() }}<div class="small text-muted">{{ $o->menu->pickup_end->format('d/m/Y') }}</div></td>
                        <td class="text-nowrap fw-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="status-{{ $o->status }}">{{ __('messages.status_'.$o->status) }}</td>
                        <td>
                            @if ($o->status == 'menunggu')
                                <form action="/order/cancel/{{ $o->id }}" method="post"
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
                        <td colspan="7" class="text-center text-muted py-5">{{ __('messages.no_data') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
