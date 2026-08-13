<?php

namespace Tests\Feature;

use App\Models\Quotation;
use App\Models\QuotationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SetsUpTenant;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase, SetsUpTenant;

    public function test_viewer_role_cannot_delete_a_quotation(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();

        $viewer = User::factory()->for($company)->create();
        $this->assignRoleToUser($viewer, $company->id, 'Viewer');

        $template = QuotationTemplate::factory()->create();
        $this->actingAs($admin);
        $quotation = Quotation::factory()->for($company)->create([
            'quotation_template_id' => $template->id,
        ]);

        $this->actingAs($viewer)
            ->delete(route('company.quotations.destroy', $quotation))
            ->assertForbidden();

        $this->assertDatabaseHas('quotations', ['id' => $quotation->id]);
    }

    public function test_viewer_role_cannot_create_a_customer(): void
    {
        [$company, ] = $this->createCompanyWithAdmin();

        $viewer = User::factory()->for($company)->create();
        $this->assignRoleToUser($viewer, $company->id, 'Viewer');

        $this->actingAs($viewer)
            ->get(route('company.customers.create'))
            ->assertForbidden();

        $this->actingAs($viewer)
            ->post(route('company.customers.store'), ['name' => 'Should Not Be Created'])
            ->assertForbidden();

        $this->assertDatabaseMissing('customers', ['name' => 'Should Not Be Created']);
    }

    public function test_sales_role_cannot_edit_company_settings(): void
    {
        [$company, ] = $this->createCompanyWithAdmin();

        $sales = User::factory()->for($company)->create();
        $this->assignRoleToUser($sales, $company->id, 'Sales');

        $this->actingAs($sales)
            ->get(route('company.settings.edit'))
            ->assertForbidden();
    }

    public function test_sales_role_can_view_and_create_customers(): void
    {
        [$company, ] = $this->createCompanyWithAdmin();

        $sales = User::factory()->for($company)->create();
        $this->assignRoleToUser($sales, $company->id, 'Sales');

        $this->actingAs($sales)
            ->get(route('company.customers.index'))
            ->assertOk();

        $this->actingAs($sales)
            ->post(route('company.customers.store'), ['name' => 'Sales Created Customer'])
            ->assertRedirect(route('company.customers.index'));

        $this->assertDatabaseHas('customers', ['name' => 'Sales Created Customer', 'company_id' => $company->id]);
    }

    public function test_company_admin_can_delete_a_quotation(): void
    {
        [$company, $admin] = $this->createCompanyWithAdmin();

        $template = QuotationTemplate::factory()->create();
        $this->actingAs($admin);
        $quotation = Quotation::factory()->for($company)->create([
            'quotation_template_id' => $template->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('company.quotations.destroy', $quotation))
            ->assertRedirect(route('company.quotations.index'));

        $this->assertSoftDeleted('quotations', ['id' => $quotation->id]);
    }
}
