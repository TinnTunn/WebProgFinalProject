@extends('layout.master')

@section('title', __('messages.order_title'))

@section('konten')
<div class="col-12 col-lg-10 mx-auto">
    <h1 class="page-title mb-4">{{ __('messages.order_title') }}</h1>

    <div class="row g-4">
        <div class="col-12 col-md-5">
            <article class="menu-card h-100">
                <div class="menu-thumb lg">
                    @if ($menu->photo)
                        <div class="photo-bg" style="background-image: url('{{ $menu->photoUrl() }}')"></div>
                        <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->name }}">
                    @else
                        {{ $menu->category->name }}
                    @endif
                </div>
                <div class="p-4 d-flex flex-column gap-3">
                    <div>
                        <div class="small fw-semibold text-muted">{{ $menu->store->name }}</div>
                        <h2 class="menu-name">{{ $menu->name }}</h2>
                    </div>
                    <div>
                        <span class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        <span class="small text-muted ms-1"><del>Rp {{ number_format($menu->normal_price, 0, ',', '.') }}</del></span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><div class="info-tile"><small>{{ __('messages.pickup_time') }}</small><strong>{{ $menu->pickupWindow() }}</strong></div></div>
                        <div class="col-6"><div class="info-tile"><small>{{ __('messages.stock_short') }}</small><strong>{{ $menu->stock }} {{ __('messages.portion') }}</strong></div></div>
                    </div>
                    @if ($menu->description)
                        <p class="small text-muted mb-0">{{ $menu->description }}</p>
                    @endif
                </div>
            </article>
        </div>

        <div class="col-12 col-md-7 d-flex flex-column gap-4">
            <div class="box p-4">
                <div class="small fw-semibold text-muted mb-1">{{ __('messages.pickup_location') }}</div>
                <div class="fw-bold">{{ $menu->store->name }}</div>
                <div class="text-muted small mb-3">{{ $menu->store->address }}, {{ $menu->store->area }}</div>
                <a href="{{ $menu->store->mapsUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">{{ __('messages.directions') }}</a>
                <p class="small text-muted mt-3 mb-0">{{ __('messages.pickup_only') }}</p>
            </div>

            <form action="/order/process" method="post" class="box p-4">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                <label for="order_qty" class="form-label">{{ __('messages.qty') }}</label>
                <input type="number" name="order_qty" id="order_qty" min="1" max="{{ min(10, $menu->stock) }}"
                    value="{{ old('order_qty', 1) }}" data-price="{{ $menu->price }}"
                    class="form-control @error('order_qty') is-invalid @enderror">
                @error('order_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="order_note" class="form-label mt-3">{{ __('messages.note') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
                <input type="text" name="order_note" id="order_note" value="{{ old('order_note') }}" maxlength="150"
                    placeholder="{{ __('messages.note_placeholder') }}"
                    class="form-control @error('order_note') is-invalid @enderror">
                @error('order_note') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div class="d-flex justify-content-between align-items-baseline border-top mt-4 pt-3">
                    <span class="fw-bold">{{ __('messages.total') }}</span>
                    <span id="total" class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>
                <p class="small text-muted mt-2">{{ __('messages.pay_info') }}</p>

                <div class="d-flex gap-2">
                    <a href="/" class="btn btn-outline-secondary">{{ __('messages.btn_back') }}</a>
                    <button type="submit" class="btn btn-primary flex-grow-1">{{ __('messages.btn_confirm_order') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const qtyInput = document.getElementById('order_qty');
    function hitungTotal() {
        const total = (parseInt(qtyInput.value) || 0) * parseInt(qtyInput.dataset.price);
        document.getElementById('total').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }
    qtyInput.addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endpush
