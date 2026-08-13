<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SetsUpTenant;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase, SetsUpTenant;

    public function test_company_cannot_view_another_companys_customer(): void
    {
        [$companyA, $userA] = $this->createCompanyWithAdmin();
        [$companyB, $userB] = $this->createCompanyWithAdmin();

        $this->actingAs($userB);
        $customerB = Customer::factory()->for($companyB)->create();

        $this->actingAs($userA)
            ->get(route('company.customers.show', $customerB))
            ->assertNotFound();
    }

    public function test_company_cannot_edit_another_companys_product(): void
    {
        [$companyA, $userA] = $this->createCompanyWithAdmin();
        [$companyB, $userB] = $this->createCompanyWithAdmin();

        $this->actingAs($userB);
        $productB = Product::factory()->for($companyB)->create();

        $this->actingAs($userA)
            ->get(route('company.products.edit', $productB))
            ->assertNotFound();

        $this->actingAs($userA)
            ->put(route('company.products.update', $productB), [
                'name' => 'Hijacked',
                'price' => 1,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('products', [
            'id' => $productB->id,
            'name' => $productB->name,
        ]);
    }

    public function test_company_cannot_view_another_companys_quotation(): void
    {
        [$companyA, $userA] = $this->createCompanyWithAdmin();
        [$companyB, $userB] = $this->createCompanyWithAdmin();

        $template = QuotationTemplate::factory()->create();
        $this->actingAs($userB);
        $quotationB = Quotation::factory()->for($companyB)->create([
            'quotation_template_id' => $template->id,
        ]);

        $this->actingAs($userA)
            ->get(route('company.quotations.show', $quotationB))
            ->assertNotFound();
    }

    public function test_company_cannot_download_another_companys_quotation_pdf(): void
    {
        [$companyA, $userA] = $this->createCompanyWithAdmin();
        [$companyB, $userB] = $this->createCompanyWithAdmin();

        $template = QuotationTemplate::factory()->create();
        $this->actingAs($userB);
        $quotationB = Quotation::factory()->for($companyB)->create([
            'quotation_template_id' => $template->id,
        ]);

        $this->actingAs($userA)
            ->get(route('company.quotations.download', $quotationB))
            ->assertNotFound();
    }

    public function test_customer_list_never_includes_other_companies_customers(): void
    {
        [$companyA, $userA] = $this->createCompanyWithAdmin();
        [$companyB, $userB] = $this->createCompanyWithAdmin();

        $this->actingAs($userA);
        Customer::factory()->count(2)->create(); // auto-scoped to companyA via BelongsToCompany

        $this->actingAs($userB);
        $customerB = Customer::factory()->for($companyB)->create(['name' => 'Only Visible To B']);

        $response = $this->actingAs($userA)->get(route('company.customers.index'));

        $response->assertOk();
        $response->assertDontSee('Only Visible To B');
    }

    public function test_direct_id_guessing_cannot_reach_another_companys_user(): void
    {
        [$companyA, $userA] = $this->createCompanyWithAdmin();
        [$companyB, $userB] = $this->createCompanyWithAdmin();

        $this->actingAs($userA)
            ->get(route('company.users.edit', $userB))
            ->assertForbidden();
    }
}
