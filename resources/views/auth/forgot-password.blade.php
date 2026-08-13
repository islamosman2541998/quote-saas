@extends('layouts.guest')

@section('title', __('common.auth.reset_password'))

@section('content')
    <h1 class="h4 fw-bold mb-3 text-center">{{ __('common.auth.reset_password') }}</h1>
    <p class="text-muted-app small mb-4 text-center">
        {{ app()->getLocale() === 'ar' ? 'أدخل بريدك الإلكتروني وسنرسل لك رابطًا لإعادة تعيين كلمة المرور.' : 'Enter your email and we will send you a password reset link.' }}
    </p>

    @session('status')
        <div class="alert alert-success">{{ $value }}</div>
    @endsession

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('common.auth.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">{{ __('common.auth.send_reset_link') }}</button>

        <div class="text-center">
            <a href="{{ route('login') }}" class="small">{{ __('common.auth.back_to_login') }}</a>
        </div>
    </form>
@endsection
