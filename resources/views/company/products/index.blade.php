@extends('layouts.app')

@section('title', __('common.nav.products'))

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')

    <x-page-header :title="__('common.nav.products')">
        <x-slot:actions>
            @can('create', App\Models\Product::class)
                <a href="{{ route('company.products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('common.actions.add') }}
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="app-card p-3 p-lg-4">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-12 col-md-5 col-lg-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="{{ $isRtl ? 'ابحث عن منتج' : 'Search products' }}">
            </div>
            <div class="col-8 col-md-4 col-lg-3">
                <select name="status" class="form-select">
                    <option value="">{{ $isRtl ? 'كل الحالات' : 'All Statuses' }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ $isRtl ? 'مفعل' : 'Active' }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ $isRtl ? 'غير مفعل' : 'Inactive' }}</option>
                </select>
            </div>
            <div class="col-4 col-md-2 col-lg-2">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i></button>
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="app-empty-state">
                <i class="bi bi-box-seam"></i>
                <p class="mt-3 mb-3 text-muted-app">{{ $isRtl ? 'لا توجد منتجات حتى الآن' : 'No products yet' }}</p>
                @can('create', App\Models\Product::class)
                    <a href="{{ route('company.products.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> {{ $isRtl ? 'إضافة أول منتج' : 'Add first product' }}
                    </a>
                @endcan
            </div>
        @else
            {{-- Desktop table --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th></th>
                            <th>{{ $isRtl ? 'اسم المنتج' : 'Name' }}</th>
                            <th>{{ $isRtl ? 'بلد المنشأ' : 'Origin' }}</th>
                            <th>{{ $isRtl ? 'السعر' : 'Price' }}</th>
                            <th>{{ $isRtl ? 'الحالة' : 'Status' }}</th>
                            <th class="text-end">{{ $isRtl ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            @include('company.products._row')
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="d-md-none d-flex flex-column gap-2">
                @foreach ($products as $product)
                    <div class="border rounded-3 p-3 d-flex gap-3 align-items-center">
                        <div class="rounded-3 bg-body-secondary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                            @if ($product->image_path)
                                <img src="{{ asset('storage/'.$product->image_path) }}" style="max-width:100%;max-height:100%;object-fit:contain;">
                            @else
                                <i class="bi bi-box-seam text-muted-app"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <div class="small text-muted-app">{{ number_format($product->price, 2) }}</div>
                        </div>
                        <div class="d-flex gap-1">
                            @can('update', $product)
                                <a href="{{ route('company.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3">{{ $products->links() }}</div>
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
