@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تعديل عرض السعر' : 'Edit Quotation')

@section('content')
    <x-page-header :title="app()->getLocale() === 'ar' ? 'تعديل عرض السعر' : 'Edit Quotation'" />

    <livewire:company.edit-quotation :quotation="$quotation" />
@endsection
