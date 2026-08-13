@php($isRtl = app()->getLocale() === 'ar')
<header class="app-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 py-2 sticky-top no-print">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#appSidebar" aria-controls="appSidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
        @isset($topbarTitle)
            <span class="fw-semibold d-none d-sm-inline">{{ $topbarTitle }}</span>
        @endisset
    </div>

    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-theme-toggle
                title="{{ __('common.app.toggle_theme') }}">
            <i class="bi bi-moon-stars-fill" data-theme-icon="light"></i>
            <i class="bi bi-sun-fill d-none" data-theme-icon="dark"></i>
        </button>

        <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-translate"></i>
            </button>
            <ul class="dropdown-menu {{ $isRtl ? 'dropdown-menu-end' : '' }}">
                <li>
                    <form action="{{ route('locale.switch') }}" method="POST">
                        @csrf
                        <input type="hidden" name="locale" value="ar">
                        <button type="submit" class="dropdown-item {{ $isRtl ? 'active' : '' }}">العربية</button>
                    </form>
                </li>
                <li>
                    <form action="{{ route('locale.switch') }}" method="POST">
                        @csrf
                        <input type="hidden" name="locale" value="en">
                        <button type="submit" class="dropdown-item {{ ! $isRtl ? 'active' : '' }}">English</button>
                    </form>
                </li>
            </ul>
        </div>

        @auth
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-1"
                        type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu {{ $isRtl ? 'dropdown-menu-end' : '' }}">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-{{ $isRtl ? 'left' : 'right' }} me-1"></i>
                                {{ __('common.nav.logout') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</header>
