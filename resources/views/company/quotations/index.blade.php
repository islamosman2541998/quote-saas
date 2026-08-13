@extends('layouts.app')

@section('title', __('common.nav.quotations'))

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')

    <x-page-header :title="__('common.nav.quotations')">
        <x-slot:actions>
            @can('create', App\Models\Quotation::class)
                <a href="{{ route('company.quotations.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ $isRtl ? 'إنشاء عرض سعر' : 'Create Quotation' }}
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-12 col-lg-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="{{ $isRtl ? 'ابحث برقم العرض أو العميل أو المنتج' : 'Search by number, customer, or product' }}">
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <select name="customer_id" class="form-select">
                    <option value="">{{ $isRtl ? 'كل العملاء' : 'All Customers' }}</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(request('customer_id') == $customer->id)>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <select name="currency" class="form-select">
                    <option value="">{{ $isRtl ? 'كل العملات' : 'All Currencies' }}</option>
                    @foreach ($currencies as $currency)
                        <option value="{{ $currency }}" @selected(request('currency') === $currency)>{{ $currency }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" title="{{ $isRtl ? 'من تاريخ' : 'From date' }}">
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" title="{{ $isRtl ? 'إلى تاريخ' : 'To date' }}">
            </div>
            <div class="col-12 col-lg-1 d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary flex-grow-1"><i class="bi bi-search"></i></button>
                @if (request()->anyFilled(['search', 'customer_id', 'currency', 'date_from', 'date_to']))
                    <a href="{{ route('company.quotations.index') }}" class="btn btn-outline-secondary flex-grow-1"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>

        @if ($quotations->isEmpty())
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
                        @foreach ($quotations as $quotation)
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
                                    <div class="d-inline-flex gap-1">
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
                                        @can('create', App\Models\Quotation::class)
                                            <form action="{{ route('company.quotations.duplicate', $quotation) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.duplicate') }}">
                                                    <i class="bi bi-files"></i>
                                                </button>
                                            </form>
                                        @endcan
                                        @can('delete', $quotation)
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-delete-form="delete-quotation-{{ $quotation->id }}" data-item-name="{{ $quotation->quotation_number }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <form id="delete-quotation-{{ $quotation->id }}" action="{{ route('company.quotations.destroy', $quotation) }}" method="POST" class="d-none">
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

            <div class="mt-3">{{ $quotations->links() }}</div>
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
