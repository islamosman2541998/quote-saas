@extends('layouts.super-admin')

@section('title', app()->getLocale() === 'ar' ? 'تعديل الشركة' : 'Edit Company')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'تعديل بيانات الشركة' : 'Edit Company'" />

    <div class="app-card p-3 p-lg-4" style="max-width: 640px;">
        <form method="POST" action="{{ route('super-admin.companies.update', $company) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الشركة' : 'Company Name' }}</label>
                <input id="name" type="text" name="name" value="{{ old('name', $company->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="slug" class="form-label">{{ app()->getLocale() === 'ar' ? 'المعرف (Slug)' : 'Slug' }}</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $company->slug) }}" class="form-control @error('slug') is-invalid @enderror" required>
                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">{{ __('common.auth.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $company->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $company->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <span class="form-label d-block">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</span>
                <x-status-badge :status="$company->status" />
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                <a href="{{ route('super-admin.companies.index') }}" class="btn btn-outline-secondary">{{ __('common.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
