@extends('layout.master')

@section('title', __('messages.nav_home'))

@section('konten')
<div class="col-12">

    <section class="row g-4 align-items-stretch mb-5">
        <div class="col-12 col-lg-7 d-flex flex-column justify-content-center">
            <h1 class="hero-title mb-3">Save food,<br><span class="text-blue">save money.</span></h1>
            <p class="hero-text mb-4">{{ __('messages.hero_text') }}</p>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <a href="#menu" class="btn btn-primary btn-lg">{{ __('messages.see_menu') }}</a>
                <span class="text-muted"><strong class="text-dark">{{ __('messages.portions', ['count' => $savedPortions]) }}</strong> {{ __('messages.saved_suffix') }}</span>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="rules h-100 d-flex flex-column gap-3">
                <div class="eyebrow">{{ __('messages.rules_title') }}</div>
                <div class="d-flex gap-3">
                    <span class="num">1</span>
                    <div><div class="fw-bold">{{ __('messages.rule1_title') }}</div><p>{{ __('messages.rule1_text') }}</p></div>
                </div>
                <div class="d-flex gap-3">
                    <span class="num">2</span>
                    <div><div class="fw-bold">{{ __('messages.rule2_title') }}</div><p>{{ __('messages.rule2_text') }}</p></div>
                </div>
                <div class="d-flex gap-3">
                    <span class="num">3</span>
                    <div><div class="fw-bold">{{ __('messages.rule3_title') }}</div><p>{{ __('messages.rule3_text') }}</p></div>
                </div>
                <div class="foot mt-auto">{{ __('messages.rules_foot') }}</div>
            </div>
        </div>
    </section>

    <section id="menu">
        <div class="mb-3">
            <h2 class="page-title">{{ __('messages.menu_nearby') }}</h2>
            <span class="text-muted">{{ $hasLocation ? __('messages.sorted_distance') : __('messages.sorted_deadline') }}</span>
        </div>

        <form action="/" method="get" id="filterForm" class="box p-3 mb-3">
            <input type="hidden" name="lat" id="lat" value="{{ request('lat') }}">
            <input type="hidden" name="lng" id="lng" value="{{ request('lng') }}">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">{{ __('messages.search_label') }}</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" maxlength="50"
                        class="form-control @error('search') is-invalid @enderror" placeholder="{{ __('messages.search_placeholder') }}">
                    @error('search') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6 col-lg-2">
                    <label for="category" class="form-label">{{ __('messages.category') }}</label>
                    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                        <option value="">{{ __('messages.all') }}</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="area" class="form-label">{{ __('messages.area') }}</label>
                    <select name="area" id="area" class="form-select">
                        <option value="">{{ __('messages.all') }}</option>
                        @foreach ($areas as $a)
                            <option value="{{ $a }}" {{ request('area') == $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="radius" class="form-label">{{ __('messages.radius') }}</label>
                    <select name="radius" id="radius" class="form-select @error('radius') is-invalid @enderror">
                        @foreach ([1, 3, 5, 10] as $r)
                            <option value="{{ $r }}" {{ $radius == $r ? 'selected' : '' }}>{{ $r }} km</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3 d-flex gap-2">
                    <button type="button" id="btnLocation" class="btn btn-outline-secondary flex-grow-1">{{ __('messages.use_location') }}</button>
                    <button type="submit" class="btn btn-dark">{{ __('messages.btn_search') }}</button>
                </div>
            </div>
        </form>

        <p class="small mb-4">
            @if ($hasLocation)
                <span class="text-muted">{{ __('messages.location_on', ['radius' => $radius]) }}</span>
                <a href="/">{{ __('messages.location_clear') }}</a>
            @else
                <span class="text-muted">{{ __('messages.location_off') }}</span>
            @endif
            <span id="locationError" class="text-danger d-none">{{ __('messages.location_denied') }}</span>
        </p>

        <div class="row g-4">
            @forelse ($menus as $m)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="menu-card h-100 d-flex flex-column">
                        <div class="menu-thumb">
                            @if ($m->photo)
                                <div class="photo-bg" style="background-image: url('{{ $m->photoUrl() }}')"></div>
                                <img src="{{ $m->photoUrl() }}" alt="{{ $m->name }}">
                            @else
                                {{ $m->category->name }}
                            @endif
                        </div>

                        <div class="p-4 d-flex flex-column gap-3 flex-grow-1">
                            <div>
                                <div class="d-flex align-items-center gap-2 small fw-semibold text-muted">
                                    @if ($m->store->logo)
                                        <img src="{{ $m->store->logoUrl() }}" alt="" class="store-logo">
                                    @endif
                                    <span>{{ $m->store->name }} &middot; {{ $m->store->area }}</span>
                                </div>
                                <h3 class="menu-name">{{ $m->name }}</h3>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="info-tile"><small>{{ __('messages.pickup_time') }}</small><strong>{{ $m->pickupWindow() }}</strong></div>
                                </div>
                                <div class="col-3">
                                    <div class="info-tile"><small>{{ __('messages.distance') }}</small><strong>{{ isset($m->distance) ? number_format($m->distance, 1, ',', '.').' km' : '-' }}</strong></div>
                                </div>
                                <div class="col-3">
                                    <div class="info-tile"><small>{{ __('messages.stock_short') }}</small><strong>{{ $m->stock }}</strong></div>
                                </div>
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="price">Rp {{ number_format($m->price, 0, ',', '.') }}</div>
                                    <div class="small text-muted"><del>Rp {{ number_format($m->normal_price, 0, ',', '.') }}</del> &middot; <span class="text-save">{{ __('messages.save_percent', ['percent' => $m->discountPercent()]) }}</span></div>
                                </div>
                                @guest
                                    <a href="/login" class="btn btn-outline-secondary">{{ __('messages.btn_order') }}</a>
                                @else
                                    @if (Auth::user()->role == 'pembeli')
                                        <a href="/order/create/{{ $m->id }}" class="btn btn-primary">{{ __('messages.btn_order') }}</a>
                                    @endif
                                @endguest
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="box p-5 text-center text-muted">{{ __('messages.no_menu') }}</div>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btnLocation').addEventListener('click', function () {
        const errorText = document.getElementById('locationError');
        if (!navigator.geolocation) {
            errorText.classList.remove('d-none');
            return;
        }
        navigator.geolocation.getCurrentPosition(function (pos) {
            document.getElementById('lat').value = pos.coords.latitude.toFixed(6);
            document.getElementById('lng').value = pos.coords.longitude.toFixed(6);
            document.getElementById('filterForm').submit();
        }, function () {
            errorText.classList.remove('d-none');
        });
    });
</script>
@endpush
