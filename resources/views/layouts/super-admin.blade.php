<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Super Admin - @yield('title', __('common.nav.dashboard'))</title>

    @if (app()->getLocale() === 'ar')
        @vite(['resources/css/app-rtl.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        <div class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar">
            <div class="offcanvas-header d-lg-none">
                <span class="fw-bold fs-5 text-primary">Super Admin</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3" style="width: 260px;">
                <div class="d-none d-lg-flex align-items-center gap-2 mb-4 px-2">
                    <i class="bi bi-shield-lock-fill text-primary fs-4"></i>
                    <span class="fw-bold fs-5">Super Admin</span>
                </div>

                <nav class="nav flex-column gap-1 flex-grow-1">
                    <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}" href="{{ route('super-admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> {{ __('common.nav.dashboard') }}
                    </a>
                    <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('super-admin.companies.*') ? 'active' : '' }}" href="{{ route('super-admin.companies.index') }}">
                        <i class="bi bi-buildings"></i> {{ __('common.nav.companies') }}
                    </a>
                    <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('super-admin.templates.*') ? 'active' : '' }}" href="{{ route('super-admin.templates.index') }}">
                        <i class="bi bi-file-earmark-ruled"></i> {{ __('common.nav.templates') }}
                    </a>
                </nav>

                <form action="{{ route('logout') }}" method="POST" class="mt-auto pt-3 border-top">
                    @csrf
                    <button type="submit" class="nav-link d-flex align-items-center gap-2 px-3 py-2 w-100 border-0 bg-transparent text-danger">
                        <i class="bi bi-box-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        {{ __('common.nav.logout') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
            @include('layouts.partials.topbar')

            <main class="flex-grow-1 p-3 p-lg-4">
                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.partials.flash')
    @stack('scripts')
</body>
</html>
