@php($isRtl = app()->getLocale() === 'ar')
<div class="document-a4 doc-modern-professional" data-bs-theme="light" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

    {{-- Full-width gradient banner header --}}
    <div class="doc-header d-flex justify-content-between align-items-center">
        <div>
            @if ($data['company']['logo_url'])
                <img src="{{ $data['company']['logo_url'] }}" class="doc-logo mb-2" style="filter: brightness(0) invert(1);" alt="">
            @endif
            <div style="font-size: 16px; font-weight: 700;">{{ $data['company']['name'] }}</div>
        </div>
        <div style="{{ $isRtl ? 'text-align:left;' : 'text-align:right;' }}">
            <div class="doc-title">{{ $isRtl ? 'عرض سعر' : 'QUOTATION' }}</div>
            <div style="opacity: 0.9; font-size: 12px;">{{ $data['quotation']['number'] }}</div>
        </div>
    </div>

    {{-- Meta strip --}}
    <div class="row g-2 mb-3">
        <div class="col-3">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase;">{{ $isRtl ? 'التاريخ' : 'Date' }}</div>
            <div style="font-size: 12px;">{{ $data['quotation']['date'] }}</div>
        </div>
        <div class="col-3">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase;">{{ $isRtl ? 'صالح حتى' : 'Valid Until' }}</div>
            <div style="font-size: 12px;">{{ $data['quotation']['valid_until'] }}</div>
        </div>
        <div class="col-3">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase;">{{ $isRtl ? 'العملة' : 'Currency' }}</div>
            <div style="font-size: 12px;">{{ $data['quotation']['currency'] }}</div>
        </div>
        <div class="col-3">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase;">{{ $isRtl ? 'مقدم إلى' : 'Quotation To' }}</div>
            <div style="font-size: 12px; font-weight: 700;">{{ $data['customer']['name'] }}</div>
        </div>
    </div>

    @if ($data['company']['email'] || $data['company']['mobile'] || $data['company']['tax_registration_number'])
        <div class="doc-muted mb-3" style="font-size: 10px;">
            {{ collect([$data['company']['email'], $data['company']['mobile'], $data['company']['tax_registration_number']])->filter()->implode(' · ') }}
        </div>
    @endif

    {{-- Items --}}
    <table class="doc-items-table mb-3">
        <thead>
            <tr>
                <th>{{ $isRtl ? 'المنتج' : 'Product' }}</th>
                <th>{{ $isRtl ? 'المنشأ' : 'Origin' }}</th>
                <th class="text-end">{{ $isRtl ? 'سعر الوحدة' : 'Unit Price' }}</th>
                <th class="text-end">{{ $isRtl ? 'الكمية' : 'Qty' }}</th>
                <th class="text-end">{{ $isRtl ? 'الإجمالي' : 'Total' }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['items'] as $item)
                <tr>
                    <td class="fw-semibold">{{ $item['product_name'] }}</td>
                    <td class="doc-muted">{{ $item['country_of_origin'] ?? '—' }}</td>
                    <td class="text-end">{{ number_format($item['unit_price'], 2) }}</td>
                    <td class="text-end">{{ rtrim(rtrim(number_format($item['quantity'], 3), '0'), '.') }}</td>
                    <td class="text-end">{{ number_format($item['line_total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals card --}}
    <div class="d-flex justify-content-end mb-4">
        <div class="doc-grand-total" style="width: 280px;">
            <div class="d-flex justify-content-between mb-1" style="font-weight: 400; font-size: 12px;">
                <span>{{ $isRtl ? 'الإجمالي الفرعي' : 'Subtotal' }}</span>
                <span>{{ number_format($data['totals']['subtotal'], 2) }}</span>
            </div>
            @if ($data['totals']['tax_enabled'])
                <div class="d-flex justify-content-between mb-1" style="font-weight: 400; font-size: 12px;">
                    <span>{{ $isRtl ? 'الضريبة' : 'Tax' }} ({{ rtrim(rtrim(number_format($data['totals']['tax_rate'], 2), '0'), '.') }}%)</span>
                    <span>{{ number_format($data['totals']['tax_amount'], 2) }}</span>
                </div>
            @endif
            <hr style="border-color: #bfdbfe; margin: 6px 0;">
            <div class="d-flex justify-content-between" style="font-size: 15px;">
                <span>{{ $isRtl ? 'الإجمالي الكلي' : 'Grand Total' }}</span>
                <span>{{ number_format($data['totals']['grand_total'], 2) }} {{ $data['quotation']['currency'] }}</span>
            </div>
        </div>
    </div>

    {{-- Terms & Contact stacked --}}
    <div class="mb-4" style="font-size: 11px;">
        <div class="fw-semibold mb-1">{{ $isRtl ? 'الشروط والأحكام' : 'Terms & Conditions' }}</div>
        <div class="doc-muted mb-3" style="white-space: pre-line;">{{ $data['terms'] }}</div>

        <div class="fw-semibold mb-1">{{ $isRtl ? 'بيانات التواصل' : 'Contact Information' }}</div>
        <div class="doc-muted">
            {{ collect([$data['contact']['mobile'], $data['contact']['email'], $data['contact']['address']])->filter()->implode(' · ') }}
        </div>
    </div>

    {{-- Stamp & Signature --}}
    <div class="d-flex justify-content-between" style="margin-top: 30px;">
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
