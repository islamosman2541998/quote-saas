@props(['icon' => 'bi-bar-chart', 'label' => '', 'value' => 0, 'color' => 'primary'])

<div class="app-card app-stat-card p-3 p-lg-4 h-100">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center bg-{{ $color }}-subtle text-{{ $color }}"
             style="width: 3rem; height: 3rem; font-size: 1.35rem;">
            <i class="bi {{ $icon }}"></i>
        </div>
        <div>
            <div class="stat-value">{{ $value }}</div>
            <div class="stat-label">{{ $label }}</div>
        </div>
    </div>
</div>
