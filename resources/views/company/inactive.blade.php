@extends('layouts.guest')

@section('title', app()->getLocale() === 'ar' ? 'الحساب غير مفعل' : 'Account Inactive')

@section('content')
    <div class="text-center">
        <i class="bi bi-person-x text-danger" style="font-size: 3rem;"></i>
        <h1 class="h4 fw-bold mt-3 mb-2">
            {{ app()->getLocale() === 'ar' ? 'حسابك غير مفعل' : 'Your Account is Inactive' }}
        </h1>
        <p class="text-muted-app mb-4">
            {{ app()->getLocale() === 'ar'
                ? 'تم إيقاف تفعيل حسابك من قبل مسؤول الشركة. يرجى التواصل معه لإعادة التفعيل.'
                : 'Your account has been deactivated by your company administrator. Please contact them to reactivate it.' }}
        </p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">{{ __('common.nav.logout') }}</button>
        </form>
    </div>
@endsection
