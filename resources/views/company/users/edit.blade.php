@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تعديل مستخدم' : 'Edit User')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'تعديل المستخدم' : 'Edit User'" />

    <div class="app-card p-3 p-lg-4" style="max-width: 560px;">
        <form method="POST" action="{{ route('company.users.update', $user) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('common.auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">{{ app()->getLocale() === 'ar' ? 'الدور' : 'Role' }}</label>
                @php($currentRole = $user->roles->first()?->name)
                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="">{{ __('common.actions.select') }}</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected(old('role', $currentRole) === $role->name)>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                <a href="{{ route('company.users.index') }}" class="btn btn-outline-secondary">{{ __('common.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
