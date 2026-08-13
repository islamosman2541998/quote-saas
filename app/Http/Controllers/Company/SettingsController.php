<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public const CURRENCIES = ['EGP', 'USD', 'SAR', 'AED'];

    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function edit(): View
    {
        $settings = $this->settings();

        $this->authorize('view', $settings);

        return view('company.settings.edit', [
            'company' => $settings->company,
            'settings' => $settings,
            'currencies' => self::CURRENCIES,
        ]);
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $this->authorize('update', $settings);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'tax_card_number' => ['nullable', 'string', 'max:100'],
            'tax_registration_number' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $settings->company->update(['name' => $validated['name']]);

        $logoPath = $settings->logo_path;

        if ($request->boolean('remove_logo')) {
            $this->images->delete($logoPath);
            $logoPath = null;
        } elseif ($request->hasFile('logo')) {
            $logoPath = $this->images->replace($logoPath, $request->file('logo'), "companies/{$settings->company_id}/logo");
        }

        $settings->update([
            'email' => $validated['email'] ?? null,
            'mobile' => $validated['mobile'] ?? null,
            'address' => $validated['address'] ?? null,
            'tax_card_number' => $validated['tax_card_number'] ?? null,
            'tax_registration_number' => $validated['tax_registration_number'] ?? null,
            'logo_path' => $logoPath,
        ]);

        return $this->saved('company');
    }

    public function updateQuotation(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $this->authorize('update', $settings);

        $validated = $request->validate([
            'default_currency' => ['required', 'string', 'in:'.implode(',', self::CURRENCIES)],
            'default_terms_and_conditions' => ['nullable', 'string', 'max:5000'],
        ]);

        $settings->update($validated);

        return $this->saved('quotation');
    }

    public function updateTax(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $this->authorize('update', $settings);

        $validated = $request->validate([
            'tax_enabled' => ['nullable', 'boolean'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $settings->update([
            'tax_enabled' => $request->boolean('tax_enabled'),
            'tax_rate' => $validated['tax_rate'],
        ]);

        return $this->saved('tax');
    }

    public function updateStampSignature(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $this->authorize('update', $settings);

        $validated = $request->validate([
            'stamp_label' => ['nullable', 'string', 'max:255'],
            'signature_label' => ['nullable', 'string', 'max:255'],
            'stamp' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3048'],
            'signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_stamp' => ['nullable', 'boolean'],
            'remove_signature' => ['nullable', 'boolean'],
        ]);

        $stampPath = $settings->stamp_path;
        $signaturePath = $settings->signature_path;

        if ($request->boolean('remove_stamp')) {
            $this->images->delete($stampPath);
            $stampPath = null;
        } elseif ($request->hasFile('stamp')) {
            $stampPath = $this->images->replace($stampPath, $request->file('stamp'), "companies/{$settings->company_id}/stamp");
        }

        if ($request->boolean('remove_signature')) {
            $this->images->delete($signaturePath);
            $signaturePath = null;
        } elseif ($request->hasFile('signature')) {
            $signaturePath = $this->images->replace($signaturePath, $request->file('signature'), "companies/{$settings->company_id}/signature");
        }

        $settings->update([
            'stamp_label' => $validated['stamp_label'] ?? null,
            'signature_label' => $validated['signature_label'] ?? null,
            'stamp_path' => $stampPath,
            'signature_path' => $signaturePath,
        ]);

        return $this->saved('stamp-signature');
    }

    public function updateLocalization(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $this->authorize('update', $settings);

        $validated = $request->validate([
            'default_locale' => ['required', 'in:ar,en'],
        ]);

        $settings->update($validated);

        return $this->saved('localization');
    }

    public function updateAppearance(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $this->authorize('update', $settings);

        $validated = $request->validate([
            'theme_default' => ['required', 'in:light,dark'],
        ]);

        $settings->update($validated);

        return $this->saved('appearance');
    }

    private function settings(): CompanySetting
    {
        return CompanySetting::with('company')
            ->where('company_id', auth()->user()->company_id)
            ->firstOrFail();
    }

    private function saved(string $tab): RedirectResponse
    {
        return redirect()->route('company.settings.edit', ['tab' => $tab])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ الإعدادات.' : 'Settings saved.');
    }
}
