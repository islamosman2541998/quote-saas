<?php

namespace Tests\Feature;

use App\Livewire\Company\CreateQuotation;
use App\Models\CompanySetting;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\SetsUpTenant;
use Tests\TestCase;

class QuotationCreationTest extends TestCase
{
    use RefreshDatabase, SetsUpTenant;

    private function seedActiveTemplate(): void
    {
        QuotationTemplate::factory()->create(['is_active' => true]);
    }

    public function test_creates_quotation_with_an_existing_product_and_existing_customer(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();
        $this->seedActiveTemplate();
        $this->actingAsCompanyUser($admin);

        $customer = Customer::factory()->create(['name' => 'Existing Customer']);
        $product = Product::factory()->create(['name' => 'Existing Product', 'price' => 500]);

        Livewire::test(CreateQuotation::class)
            ->set('customerType', 'existing')
            ->call('selectCustomer', $customer->id)
            ->call('selectProduct', 0, $product->id)
            ->set('items.0.quantity', 3)
            ->call('submit')
            ->assertHasNoErrors();

        $quotation = Quotation::where('customer_id', $customer->id)->firstOrFail();
        $this->assertSame(1, $quotation->items()->count());
        $this->assertSame($product->id, $quotation->items->first()->product_id);
        $this->assertEquals(1500.00, $quotation->subtotal);
    }

    public function test_new_product_is_persisted_to_the_products_library(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();
        $this->seedActiveTemplate();
        $this->actingAsCompanyUser($admin);

        $customer = Customer::factory()->create();

        Livewire::test(CreateQuotation::class)
            ->set('customerType', 'existing')
            ->call('selectCustomer', $customer->id)
            ->call('setItemSource', 0, 'new')
            ->set('items.0.product_name', 'Brand New Product')
            ->set('items.0.unit_price', 250)
            ->set('items.0.quantity', 2)
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Brand New Product',
            'price' => 250,
            'company_id' => $company->id,
        ]);

        $quotation = Quotation::where('company_id', $company->id)->firstOrFail();
        $this->assertNotNull($quotation->items->first()->product_id);
    }

    public function test_new_customer_name_is_snapshotted_without_creating_a_customer_record(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();
        $this->seedActiveTemplate();
        $this->actingAsCompanyUser($admin);

        $product = Product::factory()->create();

        Livewire::test(CreateQuotation::class)
            ->set('customerType', 'new')
            ->set('newCustomerName', 'Walk-in Customer')
            ->call('selectProduct', 0, $product->id)
            ->call('submit')
            ->assertHasNoErrors();

        $quotation = Quotation::where('company_id', $company->id)->firstOrFail();
        $this->assertNull($quotation->customer_id);
        $this->assertSame('Walk-in Customer', $quotation->customer_name);
        $this->assertDatabaseMissing('customers', ['name' => 'Walk-in Customer']);
    }

    public function test_tax_enabled_applies_companys_tax_rate(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();
        $this->seedActiveTemplate();
        CompanySetting::where('company_id', $company->id)->update(['tax_enabled' => true, 'tax_rate' => 14]);
        $this->actingAsCompanyUser($admin);

        $product = Product::factory()->create(['price' => 1000]);

        Livewire::test(CreateQuotation::class)
            ->set('customerType', 'new')
            ->set('newCustomerName', 'Tax Test Customer')
            ->call('selectProduct', 0, $product->id)
            ->set('items.0.quantity', 1)
            ->call('submit')
            ->assertHasNoErrors();

        $quotation = Quotation::where('company_id', $company->id)->firstOrFail();
        $this->assertTrue((bool) $quotation->tax_enabled);
        $this->assertEquals(1000.00, $quotation->subtotal);
        $this->assertEquals(140.00, $quotation->tax_amount);
        $this->assertEquals(1140.00, $quotation->grand_total);
    }

    public function test_tax_disabled_results_in_zero_tax_and_grand_equals_subtotal(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();
        $this->seedActiveTemplate();
        CompanySetting::where('company_id', $company->id)->update(['tax_enabled' => false]);
        $this->actingAsCompanyUser($admin);

        $product = Product::factory()->create(['price' => 1000]);

        Livewire::test(CreateQuotation::class)
            ->set('customerType', 'new')
            ->set('newCustomerName', 'No Tax Customer')
            ->call('selectProduct', 0, $product->id)
            ->set('items.0.quantity', 1)
            ->call('submit')
            ->assertHasNoErrors();

        $quotation = Quotation::where('company_id', $company->id)->firstOrFail();
        $this->assertFalse((bool) $quotation->tax_enabled);
        $this->assertEquals(0.0, $quotation->tax_amount);
        $this->assertEquals($quotation->subtotal, $quotation->grand_total);
    }

    public function test_submitting_without_an_item_or_customer_fails_validation(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();
        $this->seedActiveTemplate();
        $this->actingAsCompanyUser($admin);

        Livewire::test(CreateQuotation::class)
            ->set('customerType', 'new')
            ->set('newCustomerName', '')
            ->call('submit')
            ->assertHasErrors(['newCustomerName']);

        $this->assertSame(0, Quotation::count());
    }
}
