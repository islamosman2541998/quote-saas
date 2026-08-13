@extends('layouts.app')

@section('title', __('common.nav.users'))

@section('content')
    <x-page-header :title="__('common.nav.users')">
        <x-slot:actions>
            @can('create', App\Models\User::class)
                <a href="{{ route('company.users.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('common.actions.add') }}
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-12 col-md-6 col-lg-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث بالاسم أو البريد الإلكتروني' : 'Search by name or email' }}">
            </div>
            <div class="col-4 col-md-2 col-lg-2">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i></button>
            </div>
        </form>

        @if ($users->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-person-badge"></i>
                <p class="mt-3 mb-3 text-muted-app">{{ app()->getLocale() === 'ar' ? 'لا يوجد مستخدمون' : 'No users found' }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th>
                            <th>{{ __('common.auth.email') }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الدور' : 'Role' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th class="text-end">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->roles->pluck('name')->join('، ') ?: '—' }}</td>
                                <td><x-status-badge :status="$user->status" /></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('update', $user)
                                            <a href="{{ route('company.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('company.users.reset-password', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ app()->getLocale() === 'ar' ? 'إعادة تعيين كلمة المرور' : 'Reset password' }}">
                                                    <i class="bi bi-key"></i>
                                                </button>
                                            </form>
                                            @if ($user->status === 'active')
                                                <form action="{{ route('company.users.deactivate', $user) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="{{ __('common.actions.deactivate') }}">
                                                        <i class="bi bi-person-dash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('company.users.activate', $user) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="{{ __('common.actions.activate') }}">
                                                        <i class="bi bi-person-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                        @can('delete', $user)
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-delete-form="delete-user-{{ $user->id }}" data-item-name="{{ $user->name }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <form id="delete-user-{{ $user->id }}" action="{{ route('company.users.destroy', $user) }}" method="POST" class="d-none">
                                                @csrf @method('DELETE')
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $users->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-delete-form]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const formId = btn.getAttribute('data-delete-form');
                    const itemName = btn.getAttribute('data-item-name');
                    confirmDelete({ text: itemName }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById(formId).submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
