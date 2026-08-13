@php($isRtl = app()->getLocale() === 'ar')
<div class="document-a4 doc-corporate-classic" data-bs-theme="light" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

    {{-- Header: logo/company info on one side, QUOTATION title/meta on the other --}}
    <div class="doc-header d-flex justify-content-between align-items-start">
        <div style="max-width: 60%;">
            @if ($data['company']['logo_url'])
                <img src="{{ $data['company']['logo_url'] }}" class="doc-logo mb-2" alt="">
            @endif
            <div style="font-size: 16px; font-weight: 700;">{{ $data['company']['name'] }}</div>
            <div class="doc-muted" style="font-size: 12px;">
                @if ($data['company']['email']) <div>{{ $data['company']['email'] }}</div> @endif
                @if ($data['company']['mobile']) <div>{{ $data['company']['mobile'] }}</div> @endif
                @if ($data['company']['address']) <div>{{ $data['company']['address'] }}</div> @endif
            </div>
            @if ($data['company']['tax_registration_number'] || $data['company']['tax_card_number'])
                <div class="doc-muted" style="font-size: 11px; margin-top: 4px;">
                    @if ($data['company']['tax_registration_number'])
                        {{ $isRtl ? 'رقم التسجيل الضريبي' : 'Tax Reg. No.' }}: {{ $data['company']['tax_registration_number'] }}
                    @endif
                    @if ($data['company']['tax_card_number'])
                        &nbsp; {{ $isRtl ? 'البطاقة الضريبية' : 'Tax Card' }}: {{ $data['company']['tax_card_number'] }}
                    @endif
                </div>
            @endif
        </div>
        <div class="text-end" style="{{ $isRtl ? 'text-align:left;' : 'text-align:right;' }}">
            <div class="doc-title">{{ $isRtl ? 'عرض سعر' : 'QUOTATION' }}</div>
            <table style="margin-{{ $isRtl ? 'right' : 'left' }}: auto; font-size: 12px;">
                <tr><td class="doc-muted" style="padding-inline-end: 10px;">{{ $isRtl ? 'الرقم' : 'No.' }}</td><td class="fw-semibold">{{ $data['quotation']['number'] }}</td></tr>
                <tr><td class="doc-muted" style="padding-inline-end: 10px;">{{ $isRtl ? 'التاريخ' : 'Date' }}</td><td>{{ $data['quotation']['date'] }}</td></tr>
                <tr><td class="doc-muted" style="padding-inline-end: 10px;">{{ $isRtl ? 'صالح حتى' : 'Valid Until' }}</td><td>{{ $data['quotation']['valid_until'] }}</td></tr>
                <tr><td class="doc-muted" style="padding-inline-end: 10px;">{{ $isRtl ? 'العملة' : 'Currency' }}</td><td>{{ $data['quotation']['currency'] }}</td></tr>
            </table>
        </div>
    </div>

    {{-- Customer --}}
    <div class="doc-box mb-3">
        <div class="doc-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
            {{ $isRtl ? 'مقدم إلى' : 'Quotation To' }}
        </div>
        <div style="font-size: 15px; font-weight: 700; margin-top: 2px;">{{ $data['customer']['name'] }}</div>
    </div>

    {{-- Items --}}
    <table class="doc-items-table mb-3">
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>{{ $isRtl ? 'المنتج' : 'Product' }}</th>
                <th>{{ $isRtl ? 'المنشأ' : 'Origin' }}</th>
                <th class="text-end">{{ $isRtl ? 'سعر الوحدة' : 'Unit Price' }}</th>
                <th class="text-end">{{ $isRtl ? 'الكمية' : 'Qty' }}</th>
                <th class="text-end">{{ $isRtl ? 'الإجمالي' : 'Total' }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['items'] as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item['product_name'] }}</td>
                    <td class="doc-muted">{{ $item['country_of_origin'] ?? '—' }}</td>
                    <td class="text-end">{{ number_format($item['unit_price'], 2) }}</td>
                    <td class="text-end">{{ rtrim(rtrim(number_format($item['quantity'], 3), '0'), '.') }}</td>
                    <td class="text-end fw-semibold">{{ number_format($item['line_total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="d-flex justify-content-end mb-4">
        <table style="width: 260px; font-size: 13px;">
            <tr>
                <td class="doc-muted py-1">{{ $isRtl ? 'الإجمالي الفرعي' : 'Subtotal' }}</td>
                <td class="text-end py-1">{{ number_format($data['totals']['subtotal'], 2) }} {{ $data['quotation']['currency'] }}</td>
            </tr>
            @if ($data['totals']['tax_enabled'])
                <tr>
                    <td class="doc-muted py-1">{{ $isRtl ? 'الضريبة' : 'Tax' }} ({{ rtrim(rtrim(number_format($data['totals']['tax_rate'], 2), '0'), '.') }}%)</td>
                    <td class="text-end py-1">{{ number_format($data['totals']['tax_amount'], 2) }} {{ $data['quotation']['currency'] }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="2" style="padding-top: 8px;">
                    <div class="doc-grand-total d-flex justify-content-between">
                        <span>{{ $isRtl ? 'الإجمالي الكلي' : 'Grand Total' }}</span>
                        <span>{{ number_format($data['totals']['grand_total'], 2) }} {{ $data['quotation']['currency'] }}</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Terms & Contact --}}
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="doc-box h-100">
                <div class="fw-semibold mb-1" style="font-size: 12px;">{{ $isRtl ? 'الشروط والأحكام' : 'Terms & Conditions' }}</div>
                <div class="doc-muted" style="font-size: 11px; white-space: pre-line;">{{ $data['terms'] }}</div>
            </div>
        </div>
        <div class="col-6">
            <div class="doc-box h-100">
                <div class="fw-semibold mb-1" style="font-size: 12px;">{{ $isRtl ? 'بيانات التواصل' : 'Contact Information' }}</div>
                <div class="doc-muted" style="font-size: 11px;">
                    @if ($data['contact']['mobile']) <div>{{ $data['contact']['mobile'] }}</div> @endif
                    @if ($data['contact']['email']) <div>{{ $data['contact']['email'] }}</div> @endif
                    @if ($data['contact']['address']) <div>{{ $data['contact']['address'] }}</div> @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Stamp & Signature --}}
    <div class="d-flex justify-content-between" style="margin-top: 40px;">
        <div class="text-center">
            @if ($data['stamp']['url'])
                <img src="{{ $data['stamp']['url'] }}" class="doc-stamp d-block mb-1" alt="">
            @else
                <div style="height: 70px;"></div>
            @endif
            <div class="doc-muted" style="font-size: 11px;">{{ $data['stamp']['label'] }}</div>
        </div>
        <div class="text-center">
            @if ($data['signature']['url'])
                <img src="{{ $data['signature']['url'] }}" class="doc-signature d-block mb-1" alt="">
            @else
                <div style="height: 70px;"></div>
            @endif
            <div class="doc-muted" style="font-size: 11px;">{{ $data['signature']['label'] }}</div>
        </div>
    </div>
</div>
