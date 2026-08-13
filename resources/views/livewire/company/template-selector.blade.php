@php($isRtl = app()->getLocale() === 'ar')

<div>
    <div class="row g-3 mb-4">
        @foreach ($this->templates as $template)
            <div class="col-md-6 col-lg-4">
                <div class="app-card p-3 h-100 d-flex flex-column {{ $previewingId === $template->id ? 'border-primary' : '' }}">
                    <div class="rounded-3 bg-body-secondary d-flex align-items-center justify-content-center mb-3" style="height: 120px; overflow: hidden;">
                        @if ($template->thumbnail_path)
                            <img src="{{ asset('storage/'.$template->thumbnail_path) }}" style="max-width:100%; max-height:100%; object-fit:cover;">
                        @else
                            <i class="bi bi-file-earmark-ruled text-muted-app" style="font-size: 2.5rem;"></i>
                        @endif
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <h2 class="h6 fw-bold mb-0">{{ $template->name }}</h2>
                        @if ($this->defaultTemplateId === $template->id)
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $isRtl ? 'الافتراضي' : 'Selected' }}
                            </span>
                        @endif
                    </div>
                    <p class="text-muted-app small flex-grow-1">{{ $template->description }}</p>

                    <div class="d-flex gap-2">
                        <button type="button" wire:click="preview({{ $template->id }})"
                                class="btn btn-outline-secondary btn-sm flex-grow-1">
                            <i class="bi bi-eye"></i> {{ __('common.actions.preview') }}
                        </button>
                        <button type="button" wire:click="selectAsDefault({{ $template->id }})"
                                class="btn btn-primary btn-sm flex-grow-1" wire:loading.attr="disabled">
                            <i class="bi bi-check-lg"></i> {{ __('common.actions.select') }}
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="app-card p-3 p-lg-4">
        <h2 class="h6 fw-bold mb-3">{{ $isRtl ? 'معاينة مباشرة' : 'Live Preview' }}</h2>

        <div class="document-preview-frame" wire:loading.class="opacity-50" wire:target="preview,selectAsDefault">
            @if ($this->previewingTemplate)
                @include($this->previewingTemplate->viewName(), ['data' => $this->previewData])
            @endif
        </div>
    </div>
</div>
