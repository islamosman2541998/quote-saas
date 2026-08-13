@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تعديل عميل' : 'Edit Customer')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'تعديل بيانات العميل' : 'Edit Customer'" />

    <div class="app-card p-3 p-lg-4" style="max-width: 560px;">
        <form method="POST" action="{{ route('company.customers.update', $customer) }}" novalidate>
            @csrf
            @method('PUT')
            @include('company.customers._form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                <a href="{{ route('company.customers.index') }}" class="btn btn-outline-secondary">{{ __('common.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
