@php($isRtl = app()->getLocale() === 'ar')
<div class="document-a4 doc-minimal-executive" data-bs-theme="light" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

    {{-- Centered minimal header --}}
    <div class="doc-header text-center">
        @if ($data['company']['logo_url'])
            <img src="{{ $data['company']['logo_url'] }}" class="doc-logo mb-3" style="margin-inline: auto;" alt="">
        @endif
        <div style="font-size: 15px; font-weight: 600;">{{ $data['company']['name'] }}</div>
        <div class="doc-title mt-2">{{ $isRtl ? 'عرض سعر' : 'QUOTATION' }}</div>
        <div class="doc-muted mt-1" style="font-size: 11px;">
            {{ $data['quotation']['number'] }} &nbsp;·&nbsp; {{ $data['quotation']['date'] }}
        </div>
    </div>

    {{-- Meta row, plain text, no boxes --}}
    <div class="row mb-4" style="font-size: 12px;">
        <div class="col-4">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em;">{{ $isRtl ? 'مقدم إلى' : 'Quotation To' }}</div>
            <div class="mt-1">{{ $data['customer']['name'] }}</div>
        </div>
        <div class="col-4 text-center">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em;">{{ $isRtl ? 'صالح حتى' : 'Valid Until' }}</div>
            <div class="mt-1">{{ $data['quotation']['valid_until'] }}</div>
        </div>
        <div class="col-4" style="{{ $isRtl ? 'text-align:left;' : 'text-align:right;' }}">
            <div class="doc-muted" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em;">{{ $isRtl ? 'العملة' : 'Currency' }}</div>
            <div class="mt-1">{{ $data['quotation']['currency'] }}</div>
        </div>
    </div>

    {{-- Items: minimal grid, underline only --}}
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
                    <td>{{ $item['product_name'] }}</td>
                    <td class="doc-muted">{{ $item['country_of_origin'] ?? '—' }}</td>
                    <td class="text-end">{{ number_format($item['unit_price'], 2) }}</td>
                    <td class="text-end">{{ rtrim(rtrim(number_format($item['quantity'], 3), '0'), '.') }}</td>
                    <td class="text-end">{{ number_format($item['line_total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals: plain, right-aligned, top rule only --}}
    <div class="d-flex justify-content-end mb-5">
        <table style="width: 240px; font-size: 12px;">
            <tr>
                <td class="doc-muted py-1">{{ $isRtl ? 'الإجمالي الفرعي' : 'Subtotal' }}</td>
                <td class="text-end py-1">{{ number_format($data['totals']['subtotal'], 2) }}</td>
            </tr>
            @if ($data['totals']['tax_enabled'])
                <tr>
                    <td class="doc-muted py-1">{{ $isRtl ? 'الضريبة' : 'Tax' }} ({{ rtrim(rtrim(number_format($data['totals']['tax_rate'], 2), '0'), '.') }}%)</td>
                    <td class="text-end py-1">{{ number_format($data['totals']['tax_amount'], 2) }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="2">
                    <div class="doc-grand-total d-flex justify-content-between">
                        <span>{{ $isRtl ? 'الإجمالي الكلي' : 'Grand Total' }}</span>
                        <span>{{ number_format($data['totals']['grand_total'], 2) }} {{ $data['quotation']['currency'] }}</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Terms & Contact: plain text blocks --}}
    <div class="row mb-5" style="font-size: 11px;">
        <div class="col-6">
            <div class="doc-muted mb-1" style="text-transform: uppercase; letter-spacing: 0.08em; font-size: 10px;">{{ $isRtl ? 'الشروط والأحكام' : 'Terms & Conditions' }}</div>
            <div style="white-space: pre-line;">{{ $data['terms'] }}</div>
        </div>
        <div class="col-6">
            <div class="doc-muted mb-1" style="text-transform: uppercase; letter-spacing: 0.08em; font-size: 10px;">{{ $isRtl ? 'بيانات التواصل' : 'Contact Information' }}</div>
            @if ($data['contact']['mobile']) <div>{{ $data['contact']['mobile'] }}</div> @endif
            @if ($data['contact']['email']) <div>{{ $data['contact']['email'] }}</div> @endif
            @if ($data['contact']['address']) <div>{{ $data['contact']['address'] }}</div> @endif
        </div>
    </div>

    {{-- Stamp & Signature --}}
    <div class="d-flex justify-content-between">
        <div class="text-center">
            @if ($data['stamp']['url'])
                <img src="{{ $data['stamp']['url'] }}" class="doc-stamp d-block mb-1" alt="">
            @else
                <div style="height: 60px;"></div>
            @endif
            <div class="doc-muted" style="font-size: 10px;">{{ $data['stamp']['label'] }}</div>
        </div>
        <div class="text-center">
            @if ($data['signature']['url'])
                <img src="{{ $data['signature']['url'] }}" class="doc-signature d-block mb-1" alt="">
            @else
                <div style="height: 60px;"></div>
            @endif
            <div class="doc-muted" style="font-size: 10px;">{{ $data['signature']['label'] }}</div>
        </div>
    </div>
</div>
