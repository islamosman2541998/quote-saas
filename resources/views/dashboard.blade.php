@extends('layouts.app')

@section('title', __('common.nav.dashboard'))

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')

    <x-page-header :title="__('common.nav.dashboard')" />

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-file-earmark-text" color="primary" :value="$stats['total_quotations']"
                :label="$isRtl ? 'إجمالي عروض الأسعار' : 'Total Quotations'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-people" color="info" :value="$stats['total_customers']"
                :label="$isRtl ? 'إجمالي العملاء' : 'Total Customers'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-box-seam" color="secondary" :value="$stats['total_products']"
                :label="$isRtl ? 'إجمالي المنتجات' : 'Total Products'" />
        </div>
        <div class="col-6 col-lg-3">
            <x-stat-card icon="bi-cash-stack" color="success" :value="number_format($stats['total_quotation_value'], 2)"
                :label="$isRtl ? 'إجمالي قيمة العروض' : 'Total Quotation Value'" />
        </div>
    </div>

    <div class="app-card p-3 p-lg-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h6 fw-bold mb-0">{{ $isRtl ? 'أحدث عروض الأسعار' : 'Recent Quotations' }}</h2>
            @can('viewAny', App\Models\Quotation::class)
                <a href="{{ route('company.quotations.index') }}" class="small">
                    {{ $isRtl ? 'عرض الكل' : 'View all' }}
                </a>
            @endcan
        </div>

        @if ($recentQuotations->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-file-earmark-text"></i>
                <p class="mt-3 mb-3 text-muted-app">{{ $isRtl ? 'لا توجد عروض أسعار حتى الآن' : 'No quotations yet' }}</p>
                @can('create', App\Models\Quotation::class)
                    <a href="{{ route('company.quotations.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> {{ $isRtl ? 'إنشاء أول عرض سعر' : 'Create first quotation' }}
                    </a>
                @endcan
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ $isRtl ? 'الرقم' : 'Number' }}</th>
                            <th>{{ $isRtl ? 'العميل' : 'Customer' }}</th>
                            <th>{{ $isRtl ? 'التاريخ' : 'Date' }}</th>
                            <th>{{ $isRtl ? 'صالح حتى' : 'Valid Until' }}</th>
                            <th>{{ $isRtl ? 'العملة' : 'Currency' }}</th>
                            <th>{{ $isRtl ? 'الإجمالي' : 'Total' }}</th>
                            <th>{{ $isRtl ? 'القالب' : 'Template' }}</th>
                            <th>{{ $isRtl ? 'أنشئ بواسطة' : 'Created By' }}</th>
                            <th class="text-end">{{ $isRtl ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentQuotations as $quotation)
                            <tr>
                                <td class="fw-semibold">{{ $quotation->quotation_number }}</td>
                                <td>{{ $quotation->customer_name }}</td>
                                <td>{{ $quotation->quotation_date->format('Y-m-d') }}</td>
                                <td>{{ $quotation->valid_until->format('Y-m-d') }}</td>
                                <td>{{ $quotation->currency }}</td>
                                <td>{{ number_format($quotation->grand_total, 2) }}</td>
                                <td>{{ $quotation->template->name ?? '—' }}</td>
                                <td>{{ $quotation->creator->name ?? '—' }}</td>
                                <td class="text-end">
                                    @can('view', $quotation)
                                        <a href="{{ route('company.quotations.show', $quotation) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.view') }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    @can('update', $quotation)
                                        <a href="{{ route('company.quotations.edit', $quotation) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.edit') }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    @can('download', $quotation)
                                        <a href="{{ route('company.quotations.download', $quotation) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.download_pdf') }}">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
