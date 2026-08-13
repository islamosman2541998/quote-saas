@extends('layouts.app')

@section('title', __('common.nav.settings'))

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')
    @php($activeTab = request('tab', 'company'))

    <x-page-header :title="__('common.nav.settings')" />

    <div class="app-card p-0 overflow-hidden">
        <ul class="nav nav-tabs px-3 pt-3" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'company' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-company" type="button">
                    {{ $isRtl ? 'بيانات الشركة' : 'Company' }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'quotation' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-quotation" type="button">
                    {{ $isRtl ? 'عرض السعر' : 'Quotation' }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'tax' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-tax" type="button">
                    {{ $isRtl ? 'الضريبة' : 'Tax' }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'stamp-signature' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-stamp-signature" type="button">
                    {{ $isRtl ? 'الختم والتوقيع' : 'Stamp & Signature' }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'localization' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-localization" type="button">
                    {{ $isRtl ? 'اللغة' : 'Localization' }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'appearance' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-appearance" type="button">
                    {{ $isRtl ? 'المظهر' : 'Appearance' }}
                </button>
            </li>
        </ul>

        <div class="tab-content p-3 p-lg-4">
            {{-- ===================== Company ===================== --}}
            <div class="tab-pane fade {{ $activeTab === 'company' ? 'show active' : '' }}" id="tab-company">
                <form method="POST" action="{{ route('company.settings.company') }}" enctype="multipart/form-data" novalidate style="max-width: 640px;">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ $isRtl ? 'اسم الشركة' : 'Company Name' }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $company->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">{{ $isRtl ? 'الشعار' : 'Logo' }}</label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="border rounded-3 d-flex align-items-center justify-content-center bg-body-secondary" style="width: 96px; height: 96px;">
                                <img id="logo-preview" src="{{ $settings->logo_path ? asset('storage/'.$settings->logo_path) : '' }}"
                                     class="{{ $settings->logo_path ? '' : 'd-none' }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                <i id="logo-placeholder" class="bi bi-image text-muted-app fs-3 {{ $settings->logo_path ? 'd-none' : '' }}"></i>
                            </div>
                            <div>
                                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm @error('logo') is-invalid @enderror"
                                       data-image-preview="logo-preview" data-image-placeholder="logo-placeholder">
                                @error('logo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                @if ($settings->logo_path)
                                    <div class="form-check mt-2">
                                        <input type="checkbox" name="remove_logo" value="1" class="form-check-input" id="remove_logo">
                                        <label for="remove_logo" class="form-check-label small">{{ $isRtl ? 'إزالة الشعار' : 'Remove logo' }}</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="c-email" class="form-label">{{ __('common.auth.email') }}</label>
                            <input id="c-email" type="email" name="email" value="{{ old('email', $settings->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mobile" class="form-label">{{ $isRtl ? 'الهاتف' : 'Mobile' }}</label>
                            <input id="mobile" type="text" name="mobile" value="{{ old('mobile', $settings->mobile) }}" class="form-control @error('mobile') is-invalid @enderror">
                            @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">{{ $isRtl ? 'العنوان' : 'Address' }}</label>
                        <input id="address" type="text" name="address" value="{{ old('address', $settings->address) }}" class="form-control @error('address') is-invalid @enderror">
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tax_card_number" class="form-label">{{ $isRtl ? 'رقم البطاقة الضريبية' : 'Tax Card Number' }}</label>
                            <input id="tax_card_number" type="text" name="tax_card_number" value="{{ old('tax_card_number', $settings->tax_card_number) }}" class="form-control @error('tax_card_number') is-invalid @enderror">
                            @error('tax_card_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tax_registration_number" class="form-label">{{ $isRtl ? 'رقم التسجيل الضريبي' : 'Tax Registration Number' }}</label>
                            <input id="tax_registration_number" type="text" name="tax_registration_number" value="{{ old('tax_registration_number', $settings->tax_registration_number) }}" class="form-control @error('tax_registration_number') is-invalid @enderror">
                            @error('tax_registration_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                </form>
            </div>

            {{-- ===================== Quotation ===================== --}}
            <div class="tab-pane fade {{ $activeTab === 'quotation' ? 'show active' : '' }}" id="tab-quotation">
                <form method="POST" action="{{ route('company.settings.quotation') }}" novalidate style="max-width: 640px;">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="default_currency" class="form-label">{{ $isRtl ? 'العملة الافتراضية' : 'Default Currency' }}</label>
                        <select id="default_currency" name="default_currency" class="form-select @error('default_currency') is-invalid @enderror">
                            @foreach ($currencies as $currency)
                                <option value="{{ $currency }}" @selected(old('default_currency', $settings->default_currency) === $currency)>{{ $currency }}</option>
                            @endforeach
                        </select>
                        @error('default_currency') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="default_terms_and_conditions" class="form-label">{{ $isRtl ? 'الشروط والأحكام الافتراضية' : 'Default Terms & Conditions' }}</label>
                        <textarea id="default_terms_and_conditions" name="default_terms_and_conditions" rows="6" class="form-control @error('default_terms_and_conditions') is-invalid @enderror">{{ old('default_terms_and_conditions', $settings->default_terms_and_conditions) }}</textarea>
                        @error('default_terms_and_conditions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                </form>
            </div>

            {{-- ===================== Tax ===================== --}}
            <div class="tab-pane fade {{ $activeTab === 'tax' ? 'show active' : '' }}" id="tab-tax">
                <form method="POST" action="{{ route('company.settings.tax') }}" novalidate style="max-width: 480px;">
                    @csrf
                    @method('PUT')

                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="tax_enabled" value="1" class="form-check-input" id="tax_enabled"
                               role="switch" @checked(old('tax_enabled', $settings->tax_enabled))>
                        <label for="tax_enabled" class="form-check-label">{{ $isRtl ? 'تفعيل الضريبة' : 'Enable Tax' }}</label>
                    </div>

                    <div class="mb-3">
                        <label for="tax_rate" class="form-label">{{ $isRtl ? 'نسبة الضريبة (%)' : 'Tax Rate (%)' }}</label>
                        <input id="tax_rate" type="number" step="0.01" min="0" max="100" name="tax_rate"
                               value="{{ old('tax_rate', $settings->tax_rate) }}" class="form-control @error('tax_rate') is-invalid @enderror">
                        @error('tax_rate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                </form>
            </div>

            {{-- ===================== Stamp & Signature ===================== --}}
            <div class="tab-pane fade {{ $activeTab === 'stamp-signature' ? 'show active' : '' }}" id="tab-stamp-signature">
                <form method="POST" action="{{ route('company.settings.stamp-signature') }}" enctype="multipart/form-data" novalidate style="max-width: 640px;">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">{{ $isRtl ? 'ختم الشركة' : 'Company Stamp' }}</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="border rounded-3 d-flex align-items-center justify-content-center bg-body-secondary" style="width: 96px; height: 96px;">
                                    <img id="stamp-preview" src="{{ $settings->stamp_path ? asset('storage/'.$settings->stamp_path) : '' }}"
                                         class="{{ $settings->stamp_path ? '' : 'd-none' }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    <i id="stamp-placeholder" class="bi bi-stamp text-muted-app fs-3 {{ $settings->stamp_path ? 'd-none' : '' }}"></i>
                                </div>
                                <div>
                                    <input type="file" name="stamp" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm @error('stamp') is-invalid @enderror"
                                           data-image-preview="stamp-preview" data-image-placeholder="stamp-placeholder">
                                    @error('stamp') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                    @if ($settings->stamp_path)
                                        <div class="form-check mt-2">
                                            <input type="checkbox" name="remove_stamp" value="1" class="form-check-input" id="remove_stamp">
                                            <label for="remove_stamp" class="form-check-label small">{{ $isRtl ? 'إزالة الختم' : 'Remove stamp' }}</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <label for="stamp_label" class="form-label small">{{ $isRtl ? 'نص الختم' : 'Stamp Label' }}</label>
                            <input id="stamp_label" type="text" name="stamp_label"
                                   value="{{ old('stamp_label', $settings->stamp_label ?? ($isRtl ? 'ختم الشركة' : 'Company Stamp')) }}"
                                   class="form-control form-control-sm @error('stamp_label') is-invalid @enderror">
                            @error('stamp_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">{{ $isRtl ? 'توقيع المدير' : 'Manager Signature' }}</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="border rounded-3 d-flex align-items-center justify-content-center bg-body-secondary" style="width: 96px; height: 96px;">
                                    <img id="signature-preview" src="{{ $settings->signature_path ? asset('storage/'.$settings->signature_path) : '' }}"
                                         class="{{ $settings->signature_path ? '' : 'd-none' }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    <i id="signature-placeholder" class="bi bi-pen text-muted-app fs-3 {{ $settings->signature_path ? 'd-none' : '' }}"></i>
                                </div>
                                <div>
                                    <input type="file" name="signature" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm @error('signature') is-invalid @enderror"
                                           data-image-preview="signature-preview" data-image-placeholder="signature-placeholder">
                                    @error('signature') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                    @if ($settings->signature_path)
                                        <div class="form-check mt-2">
                                            <input type="checkbox" name="remove_signature" value="1" class="form-check-input" id="remove_signature">
                                            <label for="remove_signature" class="form-check-label small">{{ $isRtl ? 'إزالة التوقيع' : 'Remove signature' }}</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <label for="signature_label" class="form-label small">{{ $isRtl ? 'نص التوقيع' : 'Signature Label' }}</label>
                            <input id="signature_label" type="text" name="signature_label"
                                   value="{{ old('signature_label', $settings->signature_label ?? ($isRtl ? 'توقيع المدير' : 'Manager Signature')) }}"
                                   class="form-control form-control-sm @error('signature_label') is-invalid @enderror">
                            @error('signature_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                </form>
            </div>

            {{-- ===================== Localization ===================== --}}
            <div class="tab-pane fade {{ $activeTab === 'localization' ? 'show active' : '' }}" id="tab-localization">
                <form method="POST" action="{{ route('company.settings.localization') }}" novalidate style="max-width: 400px;">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="default_locale" class="form-label">{{ $isRtl ? 'اللغة الافتراضية للشركة' : 'Company Default Language' }}</label>
                        <select id="default_locale" name="default_locale" class="form-select @error('default_locale') is-invalid @enderror">
                            <option value="ar" @selected(old('default_locale', $settings->default_locale) === 'ar')>العربية</option>
                            <option value="en" @selected(old('default_locale', $settings->default_locale) === 'en')>English</option>
                        </select>
                        @error('default_locale') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                </form>
            </div>

            {{-- ===================== Appearance ===================== --}}
            <div class="tab-pane fade {{ $activeTab === 'appearance' ? 'show active' : '' }}" id="tab-appearance">
                <form method="POST" action="{{ route('company.settings.appearance') }}" novalidate style="max-width: 400px;">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="theme_default" class="form-label">{{ $isRtl ? 'المظهر الافتراضي' : 'Default Theme' }}</label>
                        <select id="theme_default" name="theme_default" class="form-select @error('theme_default') is-invalid @enderror">
                            <option value="light" @selected(old('theme_default', $settings->theme_default) === 'light')>{{ $isRtl ? 'فاتح' : 'Light' }}</option>
                            <option value="dark" @selected(old('theme_default', $settings->theme_default) === 'dark')>{{ $isRtl ? 'داكن' : 'Dark' }}</option>
                        </select>
                        @error('theme_default') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('common.actions.save') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
