<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view',

        'customers.view', 'customers.create', 'customers.edit', 'customers.delete',

        'products.view', 'products.create', 'products.edit', 'products.delete',

        'quotations.view', 'quotations.create', 'quotations.edit', 'quotations.delete',
        'quotations.print', 'quotations.download',

        'templates.view', 'templates.select',

        'users.view', 'users.create', 'users.edit', 'users.delete',

        'roles.view', 'roles.create', 'roles.edit', 'roles.delete',

        'settings.view', 'settings.edit',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
    }
}
