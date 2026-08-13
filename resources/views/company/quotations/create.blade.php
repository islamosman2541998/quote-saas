@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء عرض سعر' : 'Create Quotation')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'إنشاء عرض سعر' : 'Create Quotation'" />

    <livewire:company.create-quotation />
@endsection
