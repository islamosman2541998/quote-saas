{{-- Shared by CreateQuotation and EditQuotation. Expects $quotationNumberValue. --}}
@php($isRtl = app()->getLocale() === 'ar')

{{-- Company header (read-only) --}}
<div class="app-card p-3 p-lg-4 mb-3">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        @if ($this->company->settings->logo_path)
            <img src="{{ asset('storage/'.$this->company->settings->logo_path) }}" style="max-width:120px;max-height:60px;object-fit:contain;">
        @endif
        <div>
            <div class="fw-bold fs-5">{{ $this->company->name }}</div>
            <div class="text-muted-app small">
                {{ collect([$this->company->settings->email, $this->company->settings->mobile, $this->company->settings->address])->filter()->implode(' · ') }}
            </div>
        </div>
        <a href="{{ route('company.settings.edit') }}" class="btn btn-outline-secondary btn-sm ms-auto">
            <i class="bi bi-pencil"></i> {{ $isRtl ? 'تعديل بيانات الشركة' : 'Edit company info' }}
        </a>
    </div>
</div>

{{-- Core fields --}}
<div class="app-card p-3 p-lg-4 mb-3">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <label class="form-label small">{{ $isRtl ? 'رقم العرض' : 'Quotation No.' }}</label>
            <input type="text" value="{{ $quotationNumberValue }}" class="form-control" readonly>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small">{{ $isRtl ? 'تاريخ العرض' : 'Quotation Date' }}</label>
            <input type="date" wire:model="quotationDate" class="form-control @error('quotationDate') is-invalid @enderror">
            @error('quotationDate') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small">{{ $isRtl ? 'صالح حتى' : 'Valid Until' }}</label>
            <input type="date" wire:model="validUntil" class="form-control @error('validUntil') is-invalid @enderror">
            @error('validUntil') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small">{{ $isRtl ? 'العملة' : 'Currency' }}</label>
            <select wire:model="currency" class="form-select @error('currency') is-invalid @enderror">
                @foreach (\App\Http\Controllers\Company\SettingsController::CURRENCIES as $currencyOption)
                    <option value="{{ $currencyOption }}">{{ $currencyOption }}</option>
                @endforeach
            </select>
            @error('currency') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

{{-- Customer --}}
<div class="app-card p-3 p-lg-4 mb-3">
    <h2 class="h6 fw-bold mb-3">{{ $isRtl ? 'العميل' : 'Customer' }}</h2>

    <div class="btn-group mb-3" role="group">
        <input type="radio" class="btn-check" id="customer-existing" wire:model.live="customerType" value="existing">
        <label class="btn btn-outline-secondary" for="customer-existing">{{ $isRtl ? 'عميل حالي' : 'Existing Customer' }}</label>

        <input type="radio" class="btn-check" id="customer-new" wire:model.live="customerType" value="new">
        <label class="btn btn-outline-secondary" for="customer-new">{{ $isRtl ? 'عميل جديد' : 'New Customer' }}</label>
    </div>

    @if ($customerType === 'existing')
        <div class="position-relative" style="max-width: 420px;">
            @if ($customerId)
                @php($selectedCustomer = $this->customers->firstWhere('id', $customerId) ?? \App\Models\Customer::find($customerId))
                <div class="d-flex align-items-center justify-content-between border rounded-3 px-3 py-2">
                    <span class="fw-semibold">{{ $selectedCustomer?->name }}</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" wire:click="$set('customerId', null)">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @else
                <input type="text" wire:model.live.debounce.300ms="customerSearch" class="form-control @error('customerId') is-invalid @enderror"
                       placeholder="{{ $isRtl ? 'ابحث عن عميل...' : 'Search for a customer...' }}">
                @error('customerId') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                @if ($customerSearch !== '')
                    <ul class="list-group position-absolute w-100 shadow-sm" style="z-index: 20; max-height: 220px; overflow-y: auto;">
                        @forelse ($this->customers as $customer)
                            <li class="list-group-item list-group-item-action" style="cursor: pointer;" wire:click="selectCustomer({{ $customer->id }})">
                                {{ $customer->name }}
                                @if ($customer->company_name)
                                    <span class="text-muted-app small">— {{ $customer->company_name }}</span>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-muted-app small">{{ $isRtl ? 'لا توجد نتائج' : 'No results' }}</li>
                        @endforelse
                    </ul>
                @endif
            @endif
        </div>
    @else
        <div style="max-width: 420px;">
            <input type="text" wire:model="newCustomerName" class="form-control @error('newCustomerName') is-invalid @enderror"
                   placeholder="{{ $isRtl ? 'اسم العميل' : 'Customer Name' }}">
            @error('newCustomerName') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endif
</div>

{{-- Products --}}
<div class="app-card p-3 p-lg-4 mb-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h6 fw-bold mb-0">{{ $isRtl ? 'المنتجات' : 'Products' }}</h2>
        <button type="button" class="btn btn-primary btn-sm" wire:click="addItem">
            <i class="bi bi-plus-lg"></i> {{ $isRtl ? 'إضافة منتج' : 'Add Product' }}
        </button>
    </div>

    {{-- Desktop table layout --}}
    <div class="d-none d-lg-block table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width: 30%;">{{ $isRtl ? 'المنتج' : 'Product' }}</th>
                    <th>{{ $isRtl ? 'المنشأ' : 'Origin' }}</th>
                    <th style="width: 120px;">{{ $isRtl ? 'سعر الوحدة' : 'Unit Price' }}</th>
                    <th style="width: 110px;">{{ $isRtl ? 'الكمية' : 'Qty' }}</th>
                    <th style="width: 120px;">{{ $isRtl ? 'الإجمالي' : 'Total' }}</th>
                    <th style="width: 40px;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $index => $item)
                    <tr wire:key="item-row-{{ $index }}">
                        <td>
                            <div class="btn-group btn-group-sm mb-1" role="group">
                                <input type="radio" class="btn-check" id="src-existing-{{ $index }}" @checked($item['source'] === 'existing') wire:click="setItemSource({{ $index }}, 'existing')">
                                <label class="btn btn-outline-secondary" for="src-existing-{{ $index }}">{{ $isRtl ? 'منتجاتي' : 'My Products' }}</label>
                                <input type="radio" class="btn-check" id="src-new-{{ $index }}" @checked($item['source'] === 'new') wire:click="setItemSource({{ $index }}, 'new')">
                                <label class="btn btn-outline-secondary" for="src-new-{{ $index }}">{{ $isRtl ? 'منتج جديد' : 'New Product' }}</label>
                            </div>

                            @if ($item['source'] === 'existing')
                                @if ($item['product_id'])
                                    <div class="d-flex align-items-center justify-content-between border rounded-2 px-2 py-1">
                                        <span class="small fw-semibold">{{ $item['product_name'] }}</span>
                                        <button type="button" class="btn btn-sm btn-link p-0" wire:click="setItemSource({{ $index }}, 'existing')">
                                            <i class="bi bi-x-lg small"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="position-relative">
                                        <input type="text" wire:model.live.debounce.300ms="productSearches.{{ $index }}" class="form-control form-control-sm"
                                               placeholder="{{ $isRtl ? 'ابحث عن منتج' : 'Search product' }}">
                                        @if (($productSearches[$index] ?? '') !== '')
                                            <ul class="list-group position-absolute w-100 shadow-sm" style="z-index: 20; max-height: 200px; overflow-y: auto;">
                                                @forelse ($this->productResults($index) as $product)
                                                    <li class="list-group-item list-group-item-action small" style="cursor:pointer;" wire:click="selectProduct({{ $index }}, {{ $product->id }})">
                                                        {{ $product->name }} — {{ number_format($product->price, 2) }}
                                                    </li>
                                                @empty
                                                    <li class="list-group-item text-muted-app small">{{ $isRtl ? 'لا توجد نتائج' : 'No results' }}</li>
                                                @endforelse
                                            </ul>
                                        @endif
                                    </div>
                                @endif
                                @error("items.{$index}.product_name") <div class="text-danger small">{{ $message }}</div> @enderror
                            @else
                                <input type="text" wire:model="items.{{ $index }}.product_name" class="form-control form-control-sm @error("items.{$index}.product_name") is-invalid @enderror"
                                       placeholder="{{ $isRtl ? 'اسم المنتج' : 'Product name' }}">
                                @error("items.{$index}.product_name") <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @endif
                        </td>
                        <td>
                            <input type="text" wire:model="items.{{ $index }}.country_of_origin" class="form-control form-control-sm"
                                   @if($item['source']==='existing' && $item['product_id']) readonly @endif>
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" wire:model.live="items.{{ $index }}.unit_price"
                                   class="form-control form-control-sm @error("items.{$index}.unit_price") is-invalid @enderror">
                        </td>
                        <td>
                            <input type="number" step="0.001" min="0.001" wire:model.live="items.{{ $index }}.quantity"
                                   class="form-control form-control-sm @error("items.{$index}.quantity") is-invalid @enderror">
                        </td>
                        <td class="fw-semibold">
                            {{ number_format((float)($item['unit_price'] ?: 0) * (float)($item['quantity'] ?: 0), 2) }}
                        </td>
                        <td>
                            @if (count($items) > 1)
                                <button type="button" class="btn btn-sm btn-outline-danger" wire:click="removeItem({{ $index }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile card layout --}}
    <div class="d-lg-none d-flex flex-column gap-3">
        @foreach ($items as $index => $item)
            <div class="border rounded-3 p-3" wire:key="item-card-{{ $index }}">
                <div class="btn-group btn-group-sm mb-2 w-100" role="group">
                    <input type="radio" class="btn-check" id="m-src-existing-{{ $index }}" @checked($item['source'] === 'existing') wire:click="setItemSource({{ $index }}, 'existing')">
                    <label class="btn btn-outline-secondary" for="m-src-existing-{{ $index }}">{{ $isRtl ? 'منتجاتي' : 'My Products' }}</label>
                    <input type="radio" class="btn-check" id="m-src-new-{{ $index }}" @checked($item['source'] === 'new') wire:click="setItemSource({{ $index }}, 'new')">
                    <label class="btn btn-outline-secondary" for="m-src-new-{{ $index }}">{{ $isRtl ? 'منتج جديد' : 'New Product' }}</label>
                </div>

                @if ($item['source'] === 'existing')
                    @if ($item['product_id'])
                        <div class="d-flex align-items-center justify-content-between border rounded-2 px-2 py-1 mb-2">
                            <span class="small fw-semibold">{{ $item['product_name'] }}</span>
                            <button type="button" class="btn btn-sm btn-link p-0" wire:click="setItemSource({{ $index }}, 'existing')"><i class="bi bi-x-lg small"></i></button>
                        </div>
                    @else
                        <div class="position-relative mb-2">
                            <input type="text" wire:model.live.debounce.300ms="productSearches.{{ $index }}" class="form-control form-control-sm" placeholder="{{ $isRtl ? 'ابحث عن منتج' : 'Search product' }}">
                            @if (($productSearches[$index] ?? '') !== '')
                                <ul class="list-group position-absolute w-100 shadow-sm" style="z-index: 20;">
                                    @forelse ($this->productResults($index) as $product)
                                        <li class="list-group-item list-group-item-action small" wire:click="selectProduct({{ $index }}, {{ $product->id }})">{{ $product->name }} — {{ number_format($product->price, 2) }}</li>
                                    @empty
                                        <li class="list-group-item text-muted-app small">{{ $isRtl ? 'لا توجد نتائج' : 'No results' }}</li>
                                    @endforelse
                                </ul>
                            @endif
                        </div>
                    @endif
                @else
                    <input type="text" wire:model="items.{{ $index }}.product_name" class="form-control form-control-sm mb-2" placeholder="{{ $isRtl ? 'اسم المنتج' : 'Product name' }}">
                @endif

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small mb-0">{{ $isRtl ? 'المنشأ' : 'Origin' }}</label>
                        <input type="text" wire:model="items.{{ $index }}.country_of_origin" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-0">{{ $isRtl ? 'سعر الوحدة' : 'Unit Price' }}</label>
                        <input type="number" step="0.01" min="0" wire:model.live="items.{{ $index }}.unit_price" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-0">{{ $isRtl ? 'الكمية' : 'Qty' }}</label>
                        <input type="number" step="0.001" min="0.001" wire:model.live="items.{{ $index }}.quantity" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-0">{{ $isRtl ? 'الإجمالي' : 'Total' }}</label>
                        <div class="form-control form-control-sm bg-body-secondary fw-semibold">
                            {{ number_format((float)($item['unit_price'] ?: 0) * (float)($item['quantity'] ?: 0), 2) }}
                        </div>
                    </div>
                </div>

                @if (count($items) > 1)
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" wire:click="removeItem({{ $index }})">
                        <i class="bi bi-trash"></i> {{ __('common.actions.delete') }}
                    </button>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- Totals --}}
<div class="app-card p-3 p-lg-4 mb-3">
    <div class="d-flex justify-content-end">
        <table style="min-width: 260px;">
            <tr>
                <td class="text-muted-app py-1">{{ $isRtl ? 'الإجمالي الفرعي' : 'Subtotal' }}</td>
                <td class="text-end py-1">{{ number_format($this->totals['subtotal'], 2) }} {{ $currency }}</td>
            </tr>
            @if ($this->company->settings->tax_enabled)
                <tr>
                    <td class="text-muted-app py-1">{{ $isRtl ? 'الضريبة' : 'Tax' }} ({{ rtrim(rtrim(number_format($this->company->settings->tax_rate, 2), '0'), '.') }}%)</td>
                    <td class="text-end py-1">{{ number_format($this->totals['tax_amount'], 2) }} {{ $currency }}</td>
                </tr>
            @endif
            <tr class="fw-bold fs-5">
                <td class="py-2">{{ $isRtl ? 'الإجمالي الكلي' : 'Grand Total' }}</td>
                <td class="text-end py-2">{{ number_format($this->totals['grand_total'], 2) }} {{ $currency }}</td>
            </tr>
        </table>
    </div>
</div>

{{-- Terms --}}
<div class="app-card p-3 p-lg-4 mb-3">
    <h2 class="h6 fw-bold mb-3">{{ $isRtl ? 'الشروط والأحكام' : 'Terms & Conditions' }}</h2>
    <textarea wire:model="termsAndConditions" rows="4" class="form-control"></textarea>
    <p class="text-muted-app small mt-1 mb-0">
        {{ $isRtl ? 'تعديل الشروط هنا يخص عرض السعر الحالي فقط ولا يغير الإعدادات الافتراضية.' : 'Editing terms here only affects this quotation, not your default settings.' }}
    </p>
</div>
