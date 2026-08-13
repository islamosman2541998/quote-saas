<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Quotation;
use App\Models\QuotationTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quotation>
 */
class QuotationFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 100, 10000);
        $taxEnabled = fake()->boolean();
        $taxRate = $taxEnabled ? 14 : 0;
        $taxAmount = $taxEnabled ? round($subtotal * $taxRate / 100, 2) : 0;

        return [
            'company_id' => Company::factory(),
            'quotation_number' => 'QT-'.str_pad((string) fake()->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'customer_id' => null,
            'customer_name' => fake()->name(),
            'quotation_date' => now()->format('Y-m-d'),
            'valid_until' => now()->addDays(15)->format('Y-m-d'),
            'currency' => 'EGP',
            'quotation_template_id' => QuotationTemplate::factory(),
            'subtotal' => $subtotal,
            'tax_enabled' => $taxEnabled,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'grand_total' => $subtotal + $taxAmount,
            'terms_and_conditions' => fake()->paragraph(),
            'company_snapshot' => ['name' => fake()->company()],
            'contact_snapshot' => ['email' => fake()->companyEmail()],
        ];
    }
}
