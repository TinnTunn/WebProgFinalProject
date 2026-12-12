@extends('layout.master')

@section('title', __('messages.report_title'))

@section('konten')
<div class="col-12">
    <h1 class="page-title mb-4">{{ __('messages.report_title') }}</h1>

    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="stat-card primary">
                <div class="label">{{ __('messages.portions_saved') }}</div>
                <div class="value">{{ $portionsSaved }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="label text-muted">{{ __('messages.money_saved') }}</div>
                <div class="value">Rp {{ number_format($moneySaved, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="label text-muted">{{ __('messages.seller_revenue') }}</div>
                <div class="value">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="label text-muted">{{ __('messages.active_menus') }} / {{ __('messages.nav_store') }}</div>
                <div class="value">{{ $activeMenus }} / {{ $totalStore }}</div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 fw-bold mb-0">{{ __('messages.all_orders') }}</h2>
        <form action="/report" method="get" class="d-flex gap-2">
            <select name="status" class="form-select" aria-label="{{ __('messages.status') }}">
                <option value="">{{ __('messages.all_status') }}</option>
                @foreach (['menunggu', 'diambil', 'dibatalkan'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ __('messages.status_'.$s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-dark">{{ __('messages.filter') }}</button>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">{{ __('messages.print') }}</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">{{ __('messages.order_date') }}</th>
                    <th scope="col">{{ __('messages.order_code') }}</th>
                    <th scope="col">{{ __('messages.buyer') }}</th>
                    <th scope="col">{{ __('messages.store') }}</th>
                    <th scope="col">{{ __('messages.menu_name') }}</th>
                    <th scope="col">{{ __('messages.qty') }}</th>
                    <th scope="col">{{ __('messages.total') }}</th>
                    <th scope="col">{{ __('messages.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td class="text-nowrap text-muted">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                        <th scope="row" class="text-nowrap" style="letter-spacing: .05em;">{{ $o->code }}</th>
                        <td>{{ $o->user->name }}</td>
                        <td>{{ $o->menu->store->name }}<div class="small text-muted">{{ $o->menu->store->area }}</div></td>
                        <td>{{ $o->menu->name }}</td>
                        <td>{{ $o->qty }}</td>
                        <td class="text-nowrap fw-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="status-{{ $o->status }}">{{ __('messages.status_'.$o->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">{{ __('messages.no_data') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
