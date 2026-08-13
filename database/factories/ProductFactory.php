<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 *
 * No default company_id here on purpose: BelongsToCompany's creating hook
 * fills it from the acting user when one is present (the common case in
 * tests), and cross-tenant tests pass an explicit company via ->for($company).
 * Defaulting to Company::factory() would silently attach every plain
 * ::factory()->create() to a brand new, unrelated company instead.
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'price' => fake()->randomFloat(2, 10, 5000),
            'country_of_origin' => fake()->optional()->country(),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
