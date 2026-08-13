<?php

namespace App\Livewire\Company;

use App\Livewire\Company\Concerns\ManagesQuotationItems;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\QuotationTemplate;
use App\Services\QuotationCalculator;
use App\Services\QuotationNumberGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CreateQuotation extends Component
{
    use ManagesQuotationItems;

    public string $quotationNumber = '';

    public string $customerType = 'existing';

    public ?int $customerId = null;

    public string $customerSearch = '';

    public string $newCustomerName = '';

    public string $quotationDate;

    public string $validUntil;

    public string $currency;

    public string $termsAndConditions = '';

    private bool $submitted = false;

    public function mount(): void
    {
        $this->authorize('create', Quotation::class);

        $company = auth()->user()->company;
        $settings = $company->settings;

        $this->quotationNumber = app(QuotationNumberGenerator::class)->next($company->id);
        $this->quotationDate = now()->format('Y-m-d');
        $this->validUntil = now()->addDays(15)->format('Y-m-d');
        $this->currency = $settings->default_currency ?? 'EGP';
        $this->termsAndConditions = $settings->default_terms_and_conditions ?? '';

        $this->addItem();
    }

    #[Computed]
    public function company()
    {
        return auth()->user()->company()->with('settings')->first();
    }

    #[Computed]
    public function customers()
    {
        return Customer::query()
            ->when($this->customerSearch, fn ($q) => $q->where('name', 'like', "%{$this->customerSearch}%"))
            ->orderBy('name')
            ->limit(20)
            ->get();
    }

    #[Computed]
    public function totals(): array
    {
        $settings = $this->company->settings;

        $lines = collect($this->items)->map(fn ($item) => [
            'unit_price' => (float) ($item['unit_price'] ?: 0),
            'quantity' => (float) ($item['quantity'] ?: 0),
        ])->all();

        return app(QuotationCalculator::class)->totals($lines, (bool) $settings->tax_enabled, (float) $settings->tax_rate);
    }

    public function selectCustomer(int $customerId): void
    {
        $this->customerId = $customerId;
        $this->customerSearch = '';
    }

    public function submit()
    {
        $this->authorize('create', Quotation::class);

        if ($this->submitted) {
            return;
        }

        $this->validate($this->rules(), [], $this->attributeNames());

        $this->submitted = true;

        $company = $this->company;
        $settings = $company->settings;

        $quotation = DB::transaction(function () use ($company, $settings) {
            $calculator = app(QuotationCalculator::class);

            $lineInputs = collect($this->items)->map(fn ($item) => [
                'unit_price' => (float) $item['unit_price'],
                'quantity' => (float) $item['quantity'],
            ])->all();

            $totals = $calculator->totals($lineInputs, (bool) $settings->tax_enabled, (float) $settings->tax_rate);

            $customerName = $this->customerType === 'existing'
                ? Customer::find($this->customerId)?->name ?? ''
                : $this->newCustomerName;

            $quotation = Quotation::create([
                'quotation_number' => $this->quotationNumber,
                'customer_id' => $this->customerType === 'existing' ? $this->customerId : null,
                'customer_name' => $customerName,
                'quotation_date' => $this->quotationDate,
                'valid_until' => $this->validUntil,
                'currency' => $this->currency,
                'quotation_template_id' => $settings->default_quotation_template_id
                    ?? QuotationTemplate::active()->ordered()->first()->id,
                'subtotal' => $totals['subtotal'],
                'tax_enabled' => (bool) $settings->tax_enabled,
                'tax_rate' => (float) $settings->tax_rate,
                'tax_amount' => $totals['tax_amount'],
                'grand_total' => $totals['grand_total'],
                'terms_and_conditions' => $this->termsAndConditions,
                'company_snapshot' => $settings->toCompanySnapshot($company->name),
                'contact_snapshot' => $settings->toContactSnapshot(),
                'created_by' => auth()->id(),
            ]);

            foreach ($this->items as $i => $item) {
                $productId = null;
                $productName = $item['product_name'];
                $countryOfOrigin = $item['country_of_origin'] ?: null;
                $imagePath = $item['image_path'] ?? null;

                if ($item['source'] === 'new') {
                    $newProduct = Product::create([
                        'name' => $item['product_name'],
                        'price' => (float) $item['unit_price'],
                        'country_of_origin' => $countryOfOrigin,
                        'is_active' => true,
                        'created_by' => auth()->id(),
                    ]);
                    $productId = $newProduct->id;
                } elseif (! empty($item['product_id'])) {
                    // Re-resolve through the tenant-scoped query rather than
                    // trusting the client-supplied id directly — items is a
                    // public Livewire property, so a crafted request could
                    // otherwise reference another company's product.
                    $product = Product::find($item['product_id']);

                    if ($product) {
                        $productId = $product->id;
                        $productName = $product->name;
                        $countryOfOrigin = $product->country_of_origin;
                        $imagePath = $product->image_path;
                    }
                }

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id' => $productId,
                    'product_name' => $productName,
                    'country_of_origin' => $countryOfOrigin,
                    'product_image' => $imagePath,
                    'unit_price' => (float) $item['unit_price'],
                    'quantity' => (float) $item['quantity'],
                    'line_total' => $calculator->lineTotal((float) $item['unit_price'], (float) $item['quantity']),
                    'sort_order' => $i,
                ]);
            }

            return $quotation;
        });

        session()->flash('success', app()->getLocale() === 'ar' ? 'تم إنشاء عرض السعر بنجاح.' : 'Quotation created successfully.');

        return $this->redirect(route('company.quotations.show', $quotation), navigate: false);
    }

    private function rules(): array
    {
        $rules = [
            'quotationDate' => ['required', 'date'],
            'validUntil' => ['required', 'date', 'after_or_equal:quotationDate'],
            'currency' => ['required', 'string', 'max:10'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_name' => ['required', 'string', 'max:255'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
        ];

        if ($this->customerType === 'existing') {
            $rules['customerId'] = [
                'required', 'integer',
                Rule::exists('customers', 'id')->where('company_id', auth()->user()->company_id),
            ];
        } else {
            $rules['newCustomerName'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    private function attributeNames(): array
    {
        $isRtl = app()->getLocale() === 'ar';

        return [
            'customerId' => $isRtl ? 'العميل' : 'customer',
            'newCustomerName' => $isRtl ? 'اسم العميل' : 'customer name',
            'validUntil' => $isRtl ? 'تاريخ الصلاحية' : 'valid until',
        ];
    }

    public function render()
    {
        return view('livewire.company.create-quotation');
    }
}
