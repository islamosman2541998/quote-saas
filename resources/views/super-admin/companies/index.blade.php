@extends('layouts.super-admin')

@section('title', __('common.nav.companies'))

@section('content')
    <x-page-header :title="__('common.nav.companies')">
        <x-slot:actions>
            <a href="{{ route('super-admin.companies.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                {{ app()->getLocale() === 'ar' ? 'إنشاء شركة' : 'Create Company' }}
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-12 col-md-6 col-lg-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث بالاسم أو البريد الإلكتروني' : 'Search by name or email' }}">
            </div>
            <div class="col-8 col-md-4 col-lg-3">
                <select name="status" class="form-select">
                    <option value="">{{ app()->getLocale() === 'ar' ? 'كل الحالات' : 'All Statuses' }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</option>
                    <option value="suspended" @selected(request('status') === 'suspended')>{{ app()->getLocale() === 'ar' ? 'موقوف' : 'Suspended' }}</option>
                </select>
            </div>
            <div class="col-4 col-md-2 col-lg-2">
                <button type="submit" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        @if ($companies->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-buildings"></i>
                <p class="mt-3 mb-3 text-muted-app">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد شركات مطابقة' : 'No matching companies' }}
                </p>
                <a href="{{ route('super-admin.companies.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> {{ app()->getLocale() === 'ar' ? 'إنشاء أول شركة' : 'Create first company' }}
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'اسم الشركة' : 'Company Name' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'المستخدمون' : 'Users' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'تاريخ الإنشاء' : 'Created At' }}</th>
                            <th class="text-end">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $company)
                            <tr>
                                <td class="fw-semibold">{{ $company->name }}</td>
                                <td>{{ $company->email ?? '—' }}</td>
                                <td><x-status-badge :status="$company->status" /></td>
                                <td>{{ $company->users_count }}</td>
                                <td>{{ $company->created_at->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('super-admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.edit') }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if ($company->status === 'active')
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    data-suspend-form="suspend-form-{{ $company->id }}"
                                                    data-company-name="{{ $company->name }}">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>
                                            <form id="suspend-form-{{ $company->id }}" action="{{ route('super-admin.companies.suspend', $company) }}" method="POST" class="d-none">
                                                @csrf @method('PATCH')
                                            </form>
                                        @else
                                            <form action="{{ route('super-admin.companies.activate', $company) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="{{ __('common.actions.activate') }}">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $companies->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-suspend-form]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const formId = btn.getAttribute('data-suspend-form');
                    const companyName = btn.getAttribute('data-company-name');
                    confirmDelete({
                        title: {!! app()->getLocale() === 'ar' ? "'إيقاف الشركة؟'" : "'Suspend company?'" !!},
                        text: `${companyName}`,
                        confirmButtonText: {!! app()->getLocale() === 'ar' ? "'نعم، أوقف'" : "'Yes, suspend'" !!},
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById(formId).submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
