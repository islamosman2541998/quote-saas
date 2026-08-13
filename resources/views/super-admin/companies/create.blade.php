@extends('layouts.super-admin')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء شركة' : 'Create Company')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'إنشاء شركة جديدة' : 'Create New Company'" />

    <div class="app-card p-3 p-lg-4" style="max-width: 640px;">
        <form method="POST" action="{{ route('super-admin.companies.store') }}" novalidate>
            @csrf

            <h2 class="h6 fw-bold mb-3">{{ app()->getLocale() === 'ar' ? 'بيانات الشركة' : 'Company Information' }}</h2>

            <div class="mb-3">
                <label for="name" class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الشركة' : 'Company Name' }}</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">{{ __('common.auth.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">

            <h2 class="h6 fw-bold mb-3">{{ app()->getLocale() === 'ar' ? 'مسؤول الشركة الأول' : 'First Company Admin' }}</h2>

            <div class="mb-3">
                <label for="admin_name" class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المسؤول' : 'Admin Name' }}</label>
                <input id="admin_name" type="text" name="admin_name" value="{{ old('admin_name') }}" class="form-control @error('admin_name') is-invalid @enderror" required>
                @error('admin_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="admin_email" class="form-label">{{ app()->getLocale() === 'ar' ? 'بريد المسؤول الإلكتروني' : 'Admin Email' }}</label>
                <input id="admin_email" type="email" name="admin_email" value="{{ old('admin_email') }}" class="form-control @error('admin_email') is-invalid @enderror" required>
                @error('admin_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="admin_password" class="form-label">{{ __('common.auth.password') }}</label>
                    <input id="admin_password" type="password" name="admin_password" class="form-control @error('admin_password') is-invalid @enderror" required>
                    @error('admin_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="admin_password_confirmation" class="form-label">{{ __('common.auth.confirm_password') }}</label>
                    <input id="admin_password_confirmation" type="password" name="admin_password_confirmation" class="form-control" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                <a href="{{ route('super-admin.companies.index') }}" class="btn btn-outline-secondary">{{ __('common.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
