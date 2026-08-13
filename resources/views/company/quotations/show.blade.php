@extends('layouts.app')

@section('title', $quotation->quotation_number)

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')
    @php($data = \App\Services\QuotationTemplateData::fromQuotation($quotation))

    <div class="d-flex align-items-center justify-content-between mb-4 no-print flex-wrap gap-2">
        <h1 class="h4 fw-bold mb-0">{{ $quotation->quotation_number }}</h1>
        <div class="d-flex gap-2 flex-wrap">
            @can('update', $quotation)
                <a href="{{ route('company.quotations.edit', $quotation) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil"></i> {{ __('common.actions.edit') }}
                </a>
            @endcan
            @can('create', App\Models\Quotation::class)
                <form action="{{ route('company.quotations.duplicate', $quotation) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-files"></i> {{ __('common.actions.duplicate') }}
                    </button>
                </form>
            @endcan
            @can('print', $quotation)
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer"></i> {{ __('common.actions.print') }}
                </button>
            @endcan
            @can('download', $quotation)
                <a href="{{ route('company.quotations.download', $quotation) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-download"></i> {{ __('common.actions.download_pdf') }}
                </a>
            @endcan
            @can('delete', $quotation)
                <button type="button" class="btn btn-outline-danger" data-delete-form="delete-quotation-{{ $quotation->id }}" data-item-name="{{ $quotation->quotation_number }}">
                    <i class="bi bi-trash"></i> {{ __('common.actions.delete') }}
                </button>
                <form id="delete-quotation-{{ $quotation->id }}" action="{{ route('company.quotations.destroy', $quotation) }}" method="POST" class="d-none">
                    @csrf @method('DELETE')
                </form>
            @endcan
            <a href="{{ route('company.quotations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-{{ $isRtl ? 'right' : 'left' }}"></i> {{ __('common.actions.back') }}
            </a>
        </div>
    </div>

    <div class="document-preview-frame">
        @include($quotation->template->viewName(), ['data' => $data])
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
