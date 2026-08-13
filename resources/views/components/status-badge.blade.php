@props(['status'])

@php
    $map = [
        'active' => 'success',
        'suspended' => 'danger',
        'inactive' => 'secondary',
    ];
    $color = $map[$status] ?? 'secondary';

    $labels = app()->getLocale() === 'ar'
        ? ['active' => 'نشط', 'suspended' => 'موقوف', 'inactive' => 'غير مفعل']
        : ['active' => 'Active', 'suspended' => 'Suspended', 'inactive' => 'Inactive'];
@endphp

<span class="badge bg-{{ $color }}-subtle text-{{ $color }} border border-{{ $color }}-subtle">
    {{ $labels[$status] ?? $status }}
</span>
