@extends('layouts.app')

@section('title', __('common.nav.templates'))

@section('content')
    <x-page-header :title="__('common.nav.templates')" />

    <livewire:company.template-selector />
@endsection

@push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('template-selected', (event) => {
                toastr.success(event.message ?? event[0]?.message);
            });
        });
    </script>
@endpush
