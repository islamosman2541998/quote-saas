<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-bs-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', __('auth.login'))</title>

    @if (app()->getLocale() === 'ar')
        @vite(['resources/css/app-rtl.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="auth-shell px-3">
        <div class="w-100" style="max-width: 420px;">
            <div class="text-center mb-4">
                <span class="fs-3 fw-bold text-primary">{{ config('app.name') }}</span>
            </div>
            <div class="app-card p-4 p-sm-5">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
            <div class="text-center mt-3">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="#" class="btn btn-outline-secondary {{ app()->getLocale() === 'ar' ? 'active' : '' }}"
                       onclick="event.preventDefault(); document.getElementById('locale-form-ar').submit();">العربية</a>
                    <a href="#" class="btn btn-outline-secondary {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                       onclick="event.preventDefault(); document.getElementById('locale-form-en').submit();">English</a>
                </div>
                <form id="locale-form-ar" action="{{ route('locale.switch') }}" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" name="locale" value="ar">
                </form>
                <form id="locale-form-en" action="{{ route('locale.switch') }}" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" name="locale" value="en">
                </form>
            </div>
        </div>
    </div>
</body>
</html>
