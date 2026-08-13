@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تعديل الدور' : 'Edit Role')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'تعديل الدور' : 'Edit Role'" />

    <div class="app-card p-3 p-lg-4">
        <form method="POST" action="{{ route('company.roles.update', $role) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3" style="max-width: 400px;">
                <label for="name" class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الدور' : 'Role Name' }}</label>
                <input id="name" type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <h2 class="h6 fw-bold mb-3 mt-4">{{ app()->getLocale() === 'ar' ? 'الصلاحيات' : 'Permissions' }}</h2>
            @include('company.roles._permission-fields')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                <a href="{{ route('company.roles.index') }}" class="btn btn-outline-secondary">{{ __('common.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
