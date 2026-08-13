<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'superadmin@quotesaas.test']);

        $user->forceFill([
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'is_super_admin' => true,
            'status' => 'active',
            'company_id' => null,
        ])->save();
    }
}
