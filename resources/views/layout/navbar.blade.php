<nav class="navbar navbar-expand-lg navbar-light bs-navbar">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="{{ asset('images/binusave-logo.png') }}" alt="{{ __('messages.app_name') }}"></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav"
            aria-controls="menuNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav me-auto mb-3 mb-lg-0 ms-lg-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">{{ __('messages.nav_home') }}</a>
                </li>

                @auth
                    @if (Auth::user()->role == 'pembeli')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('order') ? 'active' : '' }}" href="/order">{{ __('messages.nav_my_orders') }}</a>
                        </li>
                    @endif

                    @if (Auth::user()->role == 'penjual')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('order/incoming') ? 'active' : '' }}" href="/order/incoming">{{ __('messages.nav_incoming') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('menu*') ? 'active' : '' }}" href="/menu">{{ __('messages.nav_my_menu') }}</a>
                        </li>
                    @endif

                    @if (Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('report') ? 'active' : '' }}" href="/report">{{ __('messages.nav_report') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('store*') ? 'active' : '' }}" href="/store">{{ __('messages.nav_store') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('category*') ? 'active' : '' }}" href="/category">{{ __('messages.nav_category') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('user*') ? 'active' : '' }}" href="/user">{{ __('messages.nav_user') }}</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-3 pb-3 pb-lg-0">
                <div class="lang-toggle">
                    <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'active' : '' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                </div>

                @auth
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <div class="lh-sm">
                            <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                            <div class="text-muted" style="font-size: .75rem;">{{ __('messages.role_'.Auth::user()->role) }}</div>
                        </div>
                    </div>
                    <form action="/logout" method="post" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('messages.nav_logout') }}</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-sm btn-outline-secondary">{{ __('messages.nav_login') }}</a>
                    <a href="/register" class="btn btn-sm btn-primary">{{ __('messages.nav_register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
