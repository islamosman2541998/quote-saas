<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', __('common.nav.dashboard'))</title>

    @if (app()->getLocale() === 'ar')
        @vite(['resources/css/app-rtl.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        {{-- Sidebar (offcanvas on mobile, static column on desktop) --}}
        <div class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar">
            <div class="offcanvas-header d-lg-none">
                <span class="fw-bold fs-5 text-primary">{{ config('app.name') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3" style="width: 260px;">
                <div class="d-none d-lg-flex align-items-center gap-2 mb-4 px-2">
                    <span class="fw-bold fs-5 text-primary">{{ config('app.name') }}</span>
                </div>

                <nav class="nav flex-column gap-1 flex-grow-1">
                    <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.dashboard') ? 'active' : '' }}" href="{{ route('company.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> {{ __('common.nav.dashboard') }}
                    </a>
                    @can('viewAny', App\Models\Quotation::class)
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.quotations.*') ? 'active' : '' }}" href="{{ route('company.quotations.index') }}">
                            <i class="bi bi-file-earmark-text"></i> {{ __('common.nav.quotations') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\Customer::class)
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.customers.*') ? 'active' : '' }}" href="{{ route('company.customers.index') }}">
                            <i class="bi bi-people"></i> {{ __('common.nav.customers') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\Product::class)
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.products.*') ? 'active' : '' }}" href="{{ route('company.products.index') }}">
                            <i class="bi bi-box-seam"></i> {{ __('common.nav.products') }}
                        </a>
                    @endcan
                    @can('templates.view')
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.templates.*') ? 'active' : '' }}" href="{{ route('company.templates.index') }}">
                            <i class="bi bi-file-earmark-ruled"></i> {{ __('common.nav.templates') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.users.*') ? 'active' : '' }}" href="{{ route('company.users.index') }}">
                            <i class="bi bi-person-badge"></i> {{ __('common.nav.users') }}
                        </a>
                    @endcan
                    @can('viewAny', Spatie\Permission\Models\Role::class)
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.roles.*') ? 'active' : '' }}" href="{{ route('company.roles.index') }}">
                            <i class="bi bi-shield-lock"></i> {{ __('common.nav.roles') }}
                        </a>
                    @endcan
                    @can('settings.view')
                        <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 {{ request()->routeIs('company.settings.*') ? 'active' : '' }}" href="{{ route('company.settings.edit') }}">
                            <i class="bi bi-gear"></i> {{ __('common.nav.settings') }}
                        </a>
                    @endcan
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

        {{-- Main column --}}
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
