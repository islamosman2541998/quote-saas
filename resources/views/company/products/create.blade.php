@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'إضافة منتج' : 'Add Product')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'إضافة منتج جديد' : 'Add New Product'" />

    <div class="app-card p-3 p-lg-4" style="max-width: 560px;">
        <form method="POST" action="{{ route('company.products.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('company.products._form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                <a href="{{ route('company.products.index') }}" class="btn btn-outline-secondary">{{ __('common.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
