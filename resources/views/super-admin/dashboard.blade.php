@extends('layouts.super-admin')

@section('title', __('common.nav.dashboard'))

@section('content')
    <x-page-header :title="__('common.nav.dashboard')" />

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-buildings" color="primary" :value="$stats['total_companies']"
                :label="app()->getLocale() === 'ar' ? 'إجمالي الشركات' : 'Total Companies'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-check-circle" color="success" :value="$stats['active_companies']"
                :label="app()->getLocale() === 'ar' ? 'الشركات النشطة' : 'Active Companies'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-slash-circle" color="danger" :value="$stats['suspended_companies']"
                :label="app()->getLocale() === 'ar' ? 'الشركات الموقوفة' : 'Suspended Companies'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-person-badge" color="info" :value="$stats['total_users']"
                :label="app()->getLocale() === 'ar' ? 'إجمالي المستخدمين' : 'Total Users'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-people" color="secondary" :value="$stats['total_customers']"
                :label="app()->getLocale() === 'ar' ? 'إجمالي العملاء' : 'Total Customers'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-box-seam" color="secondary" :value="$stats['total_products']"
                :label="app()->getLocale() === 'ar' ? 'إجمالي المنتجات' : 'Total Products'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-file-earmark-text" color="secondary" :value="$stats['total_quotations']"
                :label="app()->getLocale() === 'ar' ? 'إجمالي عروض الأسعار' : 'Total Quotations'" />
        </div>
    </div>

    <div class="app-card p-3 p-lg-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h6 fw-bold mb-0">{{ app()->getLocale() === 'ar' ? 'أحدث الشركات' : 'Recent Companies' }}</h2>
            <a href="{{ route('super-admin.companies.index') }}" class="small">
                {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View all' }}
            </a>
        </div>

        @if ($recentCompanies->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-buildings"></i>
                <p class="mt-3 mb-3 text-muted-app">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد شركات حتى الآن' : 'No companies yet' }}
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
                            <th>{{ app()->getLocale() === 'ar' ? 'المسؤول' : 'Admin' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'تاريخ الإنشاء' : 'Created At' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'المستخدمون' : 'Users' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'عروض الأسعار' : 'Quotations' }}</th>
                            <th class="text-end">{{ app()->getLocale() === 'ar' ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentCompanies as $company)
                            <tr>
                                <td class="fw-semibold">{{ $company->name }}</td>
                                <td>{{ $company->users->first()?->name ?? '—' }}</td>
                                <td>{{ $company->email ?? '—' }}</td>
                                <td><x-status-badge :status="$company->status" /></td>
                                <td>{{ $company->created_at->format('Y-m-d') }}</td>
                                <td>{{ $company->users_count }}</td>
                                <td>{{ $company->quotations_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('super-admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
