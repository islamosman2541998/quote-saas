@props(['title', 'subtitle' => null])

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-muted-app small mb-0 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="d-flex align-items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
