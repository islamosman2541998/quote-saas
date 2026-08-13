<?php

namespace Database\Seeders;

use App\Actions\CreateDefaultCompanyRoles;
use App\Models\Company;
use App\Models\CompanySequence;
use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds a realistic demo tenant (mirroring the Super Admin "create company"
 * flow) plus sample customers and products, so a fresh install has real
 * data to click through without needing to build a company by hand first.
 */
class DemoCompanySeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::firstOrCreate(
            ['slug' => 'demo-trading'],
            [
                'name' => 'Demo Trading Co.',
                'email' => 'info@demo-trading.test',
                'phone' => '+20 100 000 0000',
                'status' => 'active',
            ]
        );

        CompanySetting::firstOrCreate(
            ['company_id' => $company->id],
            [
                'email' => 'info@demo-trading.test',
                'mobile' => '+20 100 000 0000',
                'address' => 'Cairo, Egypt',
                'tax_card_number' => '123-456-789',
                'tax_registration_number' => '987-654-321',
                'default_terms_and_conditions' => "1. Prices are valid until the date mentioned above.\n2. Delivery within 7-14 business days after order confirmation.\n3. Payment terms: 50% advance, 50% upon delivery.",
                'tax_enabled' => true,
                'tax_rate' => 14,
                'default_currency' => 'EGP',
                'default_locale' => 'ar',
                'theme_default' => 'light',
            ]
        );

        CompanySequence::firstOrCreate(
            ['company_id' => $company->id],
            ['last_quotation_number' => 0]
        );

        app(CreateDefaultCompanyRoles::class)->execute($company);

        $admin = User::firstOrNew(['email' => 'admin@demo-trading.test']);
        $admin->forceFill([
            'company_id' => $company->id,
            'name' => 'Ahmed Demo Admin',
            'password' => Hash::make('password'),
            'status' => 'active',
        ])->save();

        $registrar = app(PermissionRegistrar::class);
        $previousTeamId = $registrar->getPermissionsTeamId();
        $registrar->setPermissionsTeamId($company->id);
        if (! $admin->hasRole('Company Admin')) {
            $admin->assignRole('Company Admin');
        }
        $registrar->setPermissionsTeamId($previousTeamId);

        $sales = User::firstOrNew(['email' => 'sales@demo-trading.test']);
        $sales->forceFill([
            'company_id' => $company->id,
            'name' => 'Sara Sales',
            'password' => Hash::make('password'),
            'status' => 'active',
        ])->save();

        $registrar->setPermissionsTeamId($company->id);
        if (! $sales->hasRole('Sales')) {
            $sales->assignRole('Sales');
        }
        $registrar->setPermissionsTeamId($previousTeamId);

        $customers = [
            ['name' => 'Mohamed Al-Sayed', 'company_name' => 'Al-Sayed Construction', 'mobile' => '+20 101 111 2222', 'email' => 'mohamed@alsayed-construction.test', 'address' => 'Nasr City, Cairo'],
            ['name' => 'Nourhan Ibrahim', 'company_name' => 'Ibrahim Retail Group', 'mobile' => '+20 102 222 3333', 'email' => 'nourhan@ibrahim-retail.test', 'address' => 'Sheikh Zayed, Giza'],
            ['name' => 'Youssef Hassan', 'company_name' => null, 'mobile' => '+20 103 333 4444', 'email' => 'youssef.hassan@example.test', 'address' => 'Alexandria'],
        ];

        foreach ($customers as $customer) {
            $company->customers()->firstOrCreate(
                ['email' => $customer['email']],
                $customer + ['created_by' => $admin->id]
            );
        }

        $products = [
            ['name' => 'Industrial Steel Pipe 2"', 'price' => 450.00, 'country_of_origin' => 'Egypt', 'description' => 'Galvanized steel pipe, 2-inch diameter, 6-meter length.'],
            ['name' => 'Portland Cement (50kg bag)', 'price' => 210.50, 'country_of_origin' => 'Egypt', 'description' => 'Ordinary Portland Cement, Grade 42.5.'],
            ['name' => 'LED Panel Light 60x60', 'price' => 380.00, 'country_of_origin' => 'China', 'description' => '48W LED panel light, cool white, ceiling mount.'],
            ['name' => 'Copper Electrical Cable (100m roll)', 'price' => 2150.00, 'country_of_origin' => 'Germany', 'description' => '2.5mm² copper cable, PVC insulated.'],
            ['name' => 'Ceramic Floor Tile 60x60', 'price' => 95.00, 'country_of_origin' => 'Spain', 'description' => 'Polished porcelain floor tile, per square meter.'],
        ];

        foreach ($products as $product) {
            $company->products()->firstOrCreate(
                ['name' => $product['name']],
                $product + ['is_active' => true, 'created_by' => $admin->id]
            );
        }
    }
}
