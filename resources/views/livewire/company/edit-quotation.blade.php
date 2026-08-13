@php($isRtl = app()->getLocale() === 'ar')

<div>
    @include('livewire.company._quotation-form-fields', ['quotationNumberValue' => $quotation->quotation_number])

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary btn-lg" wire:click="submit" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit"><i class="bi bi-check-lg"></i> {{ __('common.actions.save') }}</span>
            <span wire:loading wire:target="submit">
                <span class="spinner-border spinner-border-sm"></span> {{ $isRtl ? 'جارٍ الحفظ...' : 'Saving...' }}
            </span>
        </button>
        <a href="{{ route('company.quotations.show', $quotation) }}" class="btn btn-outline-secondary btn-lg">{{ __('common.actions.cancel') }}</a>
    </div>
</div>
