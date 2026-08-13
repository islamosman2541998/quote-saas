<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 *
 * No default company_id here on purpose: BelongsToCompany's creating hook
 * fills it from the acting user when one is present (the common case in
 * tests), and cross-tenant tests pass an explicit company via ->for($company).
 * Defaulting to Company::factory() would silently attach every plain
 * ::factory()->create() to a brand new, unrelated company instead.
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company_name' => fake()->optional()->company(),
            'mobile' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'address' => fake()->optional()->address(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
