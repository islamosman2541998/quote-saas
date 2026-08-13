@extends('layouts.app')

@section('title', __('common.nav.customers'))

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')

    <x-page-header :title="__('common.nav.customers')">
        <x-slot:actions>
            @can('create', App\Models\Customer::class)
                <a href="{{ route('company.customers.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('common.actions.add') }}
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-12 col-md-6 col-lg-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="{{ $isRtl ? 'ابحث بالاسم أو الشركة أو البريد أو الهاتف' : 'Search by name, company, email, or phone' }}">
            </div>
            <div class="col-4 col-md-2 col-lg-2">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i></button>
            </div>
        </form>

        @if ($customers->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-people"></i>
                <p class="mt-3 mb-3 text-muted-app">{{ $isRtl ? 'لا يوجد عملاء حتى الآن' : 'No customers yet' }}</p>
                @can('create', App\Models\Customer::class)
                    <a href="{{ route('company.customers.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> {{ $isRtl ? 'إضافة أول عميل' : 'Add first customer' }}
                    </a>
                @endcan
            </div>
        @else
            {{-- Desktop table --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ $isRtl ? 'الاسم' : 'Name' }}</th>
                            <th>{{ $isRtl ? 'الشركة' : 'Company' }}</th>
                            <th>{{ $isRtl ? 'الهاتف' : 'Mobile' }}</th>
                            <th>{{ __('common.auth.email') }}</th>
                            <th>{{ $isRtl ? 'عروض الأسعار' : 'Quotations' }}</th>
                            <th>{{ $isRtl ? 'تاريخ الإنشاء' : 'Created At' }}</th>
                            <th class="text-end">{{ $isRtl ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            @include('company.customers._row')
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="d-md-none d-flex flex-column gap-2">
                @foreach ($customers as $customer)
                    <div class="border rounded-3 p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold">{{ $customer->name }}</div>
                                @if ($customer->company_name)
                                    <div class="small text-muted-app">{{ $customer->company_name }}</div>
                                @endif
                            </div>
                            <div class="d-flex gap-1">
                                @can('view', $customer)
                                    <a href="{{ route('company.customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                @endcan
                                @can('update', $customer)
                                    <a href="{{ route('company.customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                @endcan
                            </div>
                        </div>
                        <div class="small text-muted-app mt-2">
                            @if ($customer->mobile) <div><i class="bi bi-telephone"></i> {{ $customer->mobile }}</div> @endif
                            @if ($customer->email) <div><i class="bi bi-envelope"></i> {{ $customer->email }}</div> @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3">{{ $customers->links() }}</div>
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
