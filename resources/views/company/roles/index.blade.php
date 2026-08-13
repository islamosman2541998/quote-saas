@extends('layouts.app')

@section('title', __('common.nav.roles'))

@section('content')
    <x-page-header :title="__('common.nav.roles')">
        <x-slot:actions>
            @can('create', Spatie\Permission\Models\Role::class)
                <a href="{{ route('company.roles.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('common.actions.add') }}
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4">
        @if ($roles->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-shield-lock"></i>
                <p class="mt-3 mb-3 text-muted-app">{{ app()->getLocale() === 'ar' ? 'لا توجد أدوار' : 'No roles found' }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'اسم الدور' : 'Role Name' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'عدد المستخدمين' : 'Users' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'عدد الصلاحيات' : 'Permissions' }}</th>
                            <th class="text-end">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <td class="fw-semibold">{{ $role->name }}</td>
                                <td>{{ $role->users_count }}</td>
                                <td>{{ $role->permissions()->count() }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('update', $role)
                                            <a href="{{ route('company.roles.edit', $role) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $role)
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-delete-form="delete-role-{{ $role->id }}" data-item-name="{{ $role->name }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <form id="delete-role-{{ $role->id }}" action="{{ route('company.roles.destroy', $role) }}" method="POST" class="d-none">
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
