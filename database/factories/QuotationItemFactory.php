<?php

namespace Database\Factories;

use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuotationItem>
 */
class QuotationItemFactory extends Factory
{
    public function definition(): array
    {
        $unitPrice = fake()->randomFloat(2, 10, 1000);
        $quantity = fake()->randomFloat(3, 1, 20);

        return [
            'quotation_id' => Quotation::factory(),
            'product_id' => null,
            'product_name' => fake()->words(3, true),
            'country_of_origin' => fake()->country(),
            'product_image' => null,
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'line_total' => round($unitPrice * $quantity, 2),
            'sort_order' => 0,
        ];
    }
}
