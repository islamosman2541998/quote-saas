<?php

namespace Tests\Concerns;

use App\Actions\CreateDefaultCompanyRoles;
use App\Models\Company;
use App\Models\CompanySequence;
use App\Models\CompanySetting;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\PermissionRegistrar;

/**
 * Spins up a fully-configured tenant (company + settings + sequence + the
 * four default roles) the same way the real Super Admin "create company"
 * flow does, so tests exercise the actual app-configured shape rather than
 * a bare factory row missing the pieces Livewire components/policies expect.
 */
trait SetsUpTenant
{
    protected function createCompanyWithAdmin(array $userOverrides = [], string $role = 'Company Admin'): array
    {
        $this->seed(PermissionSeeder::class);

        $company = Company::factory()->create();

        CompanySetting::create([
            'company_id' => $company->id,
            'default_currency' => 'EGP',
            'tax_enabled' => false,
            'tax_rate' => 0,
        ]);

        CompanySequence::create([
            'company_id' => $company->id,
            'last_quotation_number' => 0,
        ]);

        app(CreateDefaultCompanyRoles::class)->execute($company);

        $user = User::factory()->for($company)->create($userOverrides);

        $this->assignRoleToUser($user, $company->id, $role);

        return [$company, $user];
    }

    protected function assignRoleToUser(User $user, int $companyId, string $role): void
    {
        $registrar = app(PermissionRegistrar::class);
        $previous = $registrar->getPermissionsTeamId();

        $registrar->setPermissionsTeamId($companyId);
        $user->assignRole($role);
        $registrar->setPermissionsTeamId($previous);
    }

    /**
     * Acts as the given user AND sets the Spatie permissions team id to
     * match their company. Real requests get this from the SetPermissionsTeam
     * middleware, but Livewire::test() bypasses all middleware for its
     * in-process request, so permission checks inside a component's mount()
     * would otherwise silently fail against an unset team id.
     */
    protected function actingAsCompanyUser(User $user): static
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($user->company_id);

        return $this->actingAs($user);
    }
}
