<?php

namespace App\Livewire\Company;

use App\Models\CompanySetting;
use App\Models\QuotationTemplate;
use App\Services\QuotationTemplateData;
use Livewire\Attributes\Computed;
use Livewire\Component;

class TemplateSelector extends Component
{
    public ?int $previewingId = null;

    public function mount(): void
    {
        $this->previewingId = auth()->user()->company->settings->default_quotation_template_id
            ?? QuotationTemplate::active()->ordered()->first()?->id;
    }

    #[Computed]
    public function templates()
    {
        return QuotationTemplate::active()->ordered()->get();
    }

    #[Computed]
    public function defaultTemplateId(): ?int
    {
        return auth()->user()->company->settings->default_quotation_template_id;
    }

    #[Computed]
    public function previewingTemplate(): ?QuotationTemplate
    {
        return QuotationTemplate::find($this->previewingId);
    }

    #[Computed]
    public function previewData(): array
    {
        return QuotationTemplateData::sample(auth()->user()->company);
    }

    public function preview(int $templateId): void
    {
        $this->previewingId = $templateId;
    }

    public function selectAsDefault(int $templateId): void
    {
        abort_unless(auth()->user()->can('templates.select'), 403);

        CompanySetting::where('company_id', auth()->user()->company_id)
            ->update(['default_quotation_template_id' => $templateId]);

        $this->previewingId = $templateId;

        $this->dispatch('template-selected', message: app()->getLocale() === 'ar' ? 'تم تحديد القالب الافتراضي.' : 'Default template selected.');
    }

    public function render()
    {
        return view('livewire.company.template-selector');
    }
}
