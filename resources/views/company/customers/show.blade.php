@extends('layouts.app')

@section('title', $customer->name)

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')

    <x-page-header :title="$customer->name">
        <x-slot:actions>
            @can('update', $customer)
                <a href="{{ route('company.customers.edit', $customer) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil"></i> {{ __('common.actions.edit') }}
                </a>
            @endcan
            <a href="{{ route('company.customers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-{{ $isRtl ? 'right' : 'left' }}"></i> {{ __('common.actions.back') }}
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4" style="max-width: 640px;">
        <dl class="row mb-0">
            <dt class="col-sm-4 text-muted-app">{{ $isRtl ? 'اسم الشركة' : 'Company Name' }}</dt>
            <dd class="col-sm-8">{{ $customer->company_name ?? '—' }}</dd>

            <dt class="col-sm-4 text-muted-app">{{ $isRtl ? 'الهاتف' : 'Mobile' }}</dt>
            <dd class="col-sm-8">{{ $customer->mobile ?? '—' }}</dd>

            <dt class="col-sm-4 text-muted-app">{{ __('common.auth.email') }}</dt>
            <dd class="col-sm-8">{{ $customer->email ?? '—' }}</dd>

            <dt class="col-sm-4 text-muted-app">{{ $isRtl ? 'العنوان' : 'Address' }}</dt>
            <dd class="col-sm-8">{{ $customer->address ?? '—' }}</dd>

            <dt class="col-sm-4 text-muted-app">{{ $isRtl ? 'ملاحظات' : 'Notes' }}</dt>
            <dd class="col-sm-8">{{ $customer->notes ?? '—' }}</dd>

            <dt class="col-sm-4 text-muted-app">{{ $isRtl ? 'تاريخ الإنشاء' : 'Created At' }}</dt>
            <dd class="col-sm-8">{{ $customer->created_at->format('Y-m-d H:i') }}</dd>
        </dl>
    </div>
@endsection
