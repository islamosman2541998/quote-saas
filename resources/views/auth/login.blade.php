@extends('layouts.guest')

@section('title', __('common.auth.login'))

@section('content')
    <h1 class="h4 fw-bold mb-4 text-center">{{ __('common.auth.login') }}</h1>

    @session('status')
        <div class="alert alert-success">{{ $value }}</div>
    @endsession

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('common.auth.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('common.auth.password') }}</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">{{ __('common.auth.remember_me') }}</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">{{ __('common.auth.login') }}</button>

        <div class="text-center">
            <a href="{{ route('password.request') }}" class="small">{{ __('common.auth.forgot_password') }}</a>
        </div>
    </form>
@endsection
