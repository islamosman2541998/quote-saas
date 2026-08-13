<?php

namespace App\Actions;

use App\Models\Company;
use Database\Seeders\PermissionSeeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds the four standard roles for a newly created company, scoped to that
 * company via Spatie's teams feature. Runs inside the company's permission
 * team context and always restores the previous context afterward, since
 * this executes from Super Admin requests that have no team of their own.
 */
class CreateDefaultCompanyRoles
{
    private const MANAGER_EXCLUDED = [
        'settings.edit', 'roles.view', 'roles.create', 'roles.edit', 'roles.delete', 'users.delete',
    ];

    private const SALES_PERMISSIONS = [
        'dashboard.view',
        'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
        'products.view',
        'quotations.view', 'quotations.create', 'quotations.edit', 'quotations.print', 'quotations.download',
        'templates.view', 'templates.select',
    ];

    public function execute(Company $company): void
    {
        $registrar = app(PermissionRegistrar::class);
        $previousTeamId = $registrar->getPermissionsTeamId();
        $registrar->setPermissionsTeamId($company->id);

        try {
            Role::findOrCreate('Company Admin', 'web')
                ->syncPermissions(PermissionSeeder::PERMISSIONS);

            Role::findOrCreate('Manager', 'web')
                ->syncPermissions(array_diff(PermissionSeeder::PERMISSIONS, self::MANAGER_EXCLUDED));

            Role::findOrCreate('Sales', 'web')
                ->syncPermissions(self::SALES_PERMISSIONS);

            Role::findOrCreate('Viewer', 'web')
                ->syncPermissions(array_values(array_filter(
                    PermissionSeeder::PERMISSIONS,
                    fn (string $permission) => str_ends_with($permission, '.view')
                )));
        } finally {
            $registrar->setPermissionsTeamId($previousTeamId);
        }
    }
}
