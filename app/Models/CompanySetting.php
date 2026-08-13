<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id', 'logo_path', 'email', 'mobile', 'address', 'tax_card_number', 'tax_registration_number',
    'stamp_path', 'stamp_label', 'signature_path', 'signature_label',
    'default_terms_and_conditions', 'tax_enabled', 'tax_rate', 'default_currency',
    'default_quotation_template_id', 'default_locale', 'theme_default',
])]
class CompanySetting extends Model
{
    protected function casts(): array
    {
        return [
            'tax_enabled' => 'boolean',
            'tax_rate' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * The frozen-in-time slice of company info a new/re-saved quotation
     * embeds in its company_snapshot column — never read live from here
     * again once stored, so later settings edits can't rewrite history.
     */
    public function toCompanySnapshot(string $companyName): array
    {
        return [
            'name' => $companyName,
            'logo_path' => $this->logo_path,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'address' => $this->address,
            'tax_card_number' => $this->tax_card_number,
            'tax_registration_number' => $this->tax_registration_number,
            'stamp_path' => $this->stamp_path,
            'stamp_label' => $this->stamp_label,
            'signature_path' => $this->signature_path,
            'signature_label' => $this->signature_label,
        ];
    }

    public function toContactSnapshot(): array
    {
        return [
            'email' => $this->email,
            'mobile' => $this->mobile,
            'address' => $this->address,
        ];
    }
}
