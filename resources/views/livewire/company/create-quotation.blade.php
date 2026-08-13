@php($isRtl = app()->getLocale() === 'ar')

<div>
    @include('livewire.company._quotation-form-fields', ['quotationNumberValue' => $quotationNumber])

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary btn-lg" wire:click="submit" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit"><i class="bi bi-check-lg"></i> {{ $isRtl ? 'إنشاء عرض السعر' : 'Create Quotation' }}</span>
            <span wire:loading wire:target="submit">
                <span class="spinner-border spinner-border-sm"></span> {{ $isRtl ? 'جارٍ الإنشاء...' : 'Creating...' }}
            </span>
        </button>
        <a href="{{ route('company.quotations.index') }}" class="btn btn-outline-secondary btn-lg">{{ __('common.actions.cancel') }}</a>
    </div>
</div>
