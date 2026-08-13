<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Quotation;
use Illuminate\Support\Facades\Storage;

/**
 * Builds the single data contract every quotation template Blade view
 * renders from — Preview and the real Create/View/PDF flow all resolve to
 * the same array shape, so switching templates never changes what data is
 * available (spec #26).
 */
class QuotationTemplateData
{
    /**
     * Built entirely from the quotation's own stored snapshots and items —
     * never from live company_settings/product data — so a document stays
     * historically accurate even after settings or products change later.
     *
     * $asDataUris: PDF generation renders a fully self-contained HTML string
     * with no outbound HTTP calls back into the app (see QuotationPdfService
     * for why), so images must be embedded as base64 data URIs instead of
     * /storage URLs in that context.
     */
    public static function fromQuotation(Quotation $quotation, bool $asDataUris = false): array
    {
        $companySnapshot = $quotation->company_snapshot ?? [];
        $contactSnapshot = $quotation->contact_snapshot ?? [];
        $isRtl = app()->getLocale() === 'ar';

        $items = $quotation->items->map(fn ($item) => [
            'product_name' => $item->product_name,
            'country_of_origin' => $item->country_of_origin,
            'image_url' => self::imageSrc($item->product_image, $asDataUris),
            'unit_price' => (float) $item->unit_price,
            'quantity' => (float) $item->quantity,
            'line_total' => (float) $item->line_total,
        ])->all();

        return [
            'company' => [
                'name' => $companySnapshot['name'] ?? '',
                'logo_url' => self::imageSrc($companySnapshot['logo_path'] ?? null, $asDataUris),
                'email' => $companySnapshot['email'] ?? null,
                'mobile' => $companySnapshot['mobile'] ?? null,
                'address' => $companySnapshot['address'] ?? null,
                'tax_card_number' => $companySnapshot['tax_card_number'] ?? null,
                'tax_registration_number' => $companySnapshot['tax_registration_number'] ?? null,
            ],
            'quotation' => [
                'number' => $quotation->quotation_number,
                'date' => $quotation->quotation_date->format('Y-m-d'),
                'valid_until' => $quotation->valid_until->format('Y-m-d'),
                'currency' => $quotation->currency,
            ],
            'customer' => [
                'name' => $quotation->customer_name,
            ],
            'items' => $items,
            'totals' => [
                'subtotal' => (float) $quotation->subtotal,
                'tax_enabled' => (bool) $quotation->tax_enabled,
                'tax_rate' => (float) $quotation->tax_rate,
                'tax_amount' => (float) $quotation->tax_amount,
                'grand_total' => (float) $quotation->grand_total,
            ],
            'terms' => $quotation->terms_and_conditions
                ?: ($isRtl ? 'لا توجد شروط وأحكام.' : 'No terms & conditions.'),
            'contact' => [
                'email' => $contactSnapshot['email'] ?? null,
                'mobile' => $contactSnapshot['mobile'] ?? null,
                'address' => $contactSnapshot['address'] ?? null,
            ],
            'stamp' => [
                'url' => self::imageSrc($companySnapshot['stamp_path'] ?? null, $asDataUris),
                'label' => $companySnapshot['stamp_label'] ?: ($isRtl ? 'ختم الشركة' : 'Company Stamp'),
            ],
            'signature' => [
                'url' => self::imageSrc($companySnapshot['signature_path'] ?? null, $asDataUris),
                'label' => $companySnapshot['signature_label'] ?: ($isRtl ? 'توقيع المدير' : 'Manager Signature'),
            ],
        ];
    }

    public static function sample(Company $company): array
    {
        $settings = $company->settings;
        $isRtl = app()->getLocale() === 'ar';
        $currency = $settings?->default_currency ?? 'EGP';

        $items = [
            [
                'product_name' => $isRtl ? 'منتج تجريبي أ' : 'Sample Product A',
                'country_of_origin' => $isRtl ? 'مصر' : 'Egypt',
                'image_url' => null,
                'unit_price' => 1500.00,
                'quantity' => 2,
                'line_total' => 3000.00,
            ],
            [
                'product_name' => $isRtl ? 'منتج تجريبي ب' : 'Sample Product B',
                'country_of_origin' => $isRtl ? 'الإمارات' : 'UAE',
                'image_url' => null,
                'unit_price' => 800.00,
                'quantity' => 5,
                'line_total' => 4000.00,
            ],
        ];

        $subtotal = array_sum(array_column($items, 'line_total'));
        $taxEnabled = (bool) ($settings?->tax_enabled ?? false);
        $taxRate = (float) ($settings?->tax_rate ?? 0);
        $taxAmount = $taxEnabled ? round($subtotal * $taxRate / 100, 2) : 0;
        $grandTotal = $subtotal + $taxAmount;

        return [
            'company' => [
                'name' => $company->name,
                'logo_url' => $settings?->logo_path ? Storage::disk('public')->url($settings->logo_path) : null,
                'email' => $settings?->email,
                'mobile' => $settings?->mobile,
                'address' => $settings?->address,
                'tax_card_number' => $settings?->tax_card_number,
                'tax_registration_number' => $settings?->tax_registration_number,
            ],
            'quotation' => [
                'number' => 'QT-000001',
                'date' => now()->format('Y-m-d'),
                'valid_until' => now()->addDays(15)->format('Y-m-d'),
                'currency' => $currency,
            ],
            'customer' => [
                'name' => $isRtl ? 'عميل تجريبي' : 'Sample Customer',
            ],
            'items' => $items,
            'totals' => [
                'subtotal' => $subtotal,
                'tax_enabled' => $taxEnabled,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'grand_total' => $grandTotal,
            ],
            'terms' => $settings?->default_terms_and_conditions
                ?: ($isRtl ? 'الشروط والأحكام الافتراضية ستظهر هنا.' : 'Default terms & conditions will appear here.'),
            'contact' => [
                'email' => $settings?->email,
                'mobile' => $settings?->mobile,
                'address' => $settings?->address,
            ],
            'stamp' => [
                'url' => $settings?->stamp_path ? Storage::disk('public')->url($settings->stamp_path) : null,
                'label' => $settings?->stamp_label ?: ($isRtl ? 'ختم الشركة' : 'Company Stamp'),
            ],
            'signature' => [
                'url' => $settings?->signature_path ? Storage::disk('public')->url($settings->signature_path) : null,
                'label' => $settings?->signature_label ?: ($isRtl ? 'توقيع المدير' : 'Manager Signature'),
            ],
        ];
    }

    private static function imageSrc(?string $path, bool $asDataUri): ?string
    {
        if (! $path) {
            return null;
        }

        if (! $asDataUri) {
            return Storage::disk('public')->url($path);
        }

        if (! Storage::disk('public')->exists($path)) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'image/png';
        $contents = Storage::disk('public')->get($path);

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }
}
