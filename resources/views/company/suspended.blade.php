@extends('layouts.guest')

@section('title', app()->getLocale() === 'ar' ? 'الحساب موقوف' : 'Account Suspended')

@section('content')
    <div class="text-center">
        <i class="bi bi-slash-circle text-danger" style="font-size: 3rem;"></i>
        <h1 class="h4 fw-bold mt-3 mb-2">
            {{ app()->getLocale() === 'ar' ? 'تم إيقاف حساب شركتكم' : 'Your Company Account is Suspended' }}
        </h1>
        <p class="text-muted-app mb-4">
            {{ app()->getLocale() === 'ar'
                ? 'تم إيقاف الوصول إلى هذا الحساب مؤقتًا. يرجى التواصل مع إدارة النظام لمزيد من التفاصيل.'
                : 'Access to this account has been temporarily suspended. Please contact the system administrator for more details.' }}
        </p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">{{ __('common.nav.logout') }}</button>
        </form>
    </div>
@endsection
