<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * Explicitly includes every column even where the DB has a default
     * (is_super_admin, preferred_locale, preferred_theme, created_by) — a
     * freshly-created model only has in-memory attributes for what was part
     * of the insert, not DB-side defaults, and this app runs with
     * Model::preventAccessingMissingAttributes() enabled outside production,
     * so touching an unset column (e.g. the BelongsToCompany scope reading
     * is_super_admin) throws immediately in tests using actingAs() with a
     * freshly-made model instead of a query-refetched one.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'is_super_admin' => false,
            'status' => 'active',
            'preferred_locale' => null,
            'preferred_theme' => null,
            'created_by' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function superAdmin(): static
    {
        return $this->state(fn () => [
            'company_id' => null,
            'is_super_admin' => true,
        ]);
    }
}
