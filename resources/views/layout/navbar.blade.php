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
                    <div class="dropdown">
                        <button type="button" class="user-chip {{ request()->is('profile') ? 'active' : '' }}" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar">
                                @if (Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                @endif
                            </span>
                            <span class="lh-sm text-start">
                                <span class="d-block user-chip-name">{{ Auth::user()->name }}</span>
                                <span class="d-block user-chip-role">{{ __('messages.role_'.Auth::user()->role) }}</span>
                            </span>
                            <svg class="user-chip-caret" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end user-menu" aria-labelledby="userMenu">
                            <div class="user-menu-head">
                                <span class="avatar lg">
                                    @if (Auth::user()->avatar)
                                        <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}">
                                    @else
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    @endif
                                </span>
                                <span class="lh-sm">
                                    <span class="d-block fw-bold">{{ Auth::user()->name }}</span>
                                    <span class="d-block small text-muted text-break">{{ Auth::user()->email }}</span>
                                </span>
                            </div>
                            <a href="/profile" class="dropdown-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M4 20c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                {{ __('messages.profile_title') }}
                            </a>
                            <form action="/logout" method="post">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 16l-4-4 4-4M6 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ __('messages.nav_logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="btn btn-sm btn-outline-secondary">{{ __('messages.nav_login') }}</a>
                    <a href="/register" class="btn btn-sm btn-primary">{{ __('messages.nav_register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
