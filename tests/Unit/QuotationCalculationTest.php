<?php

namespace Tests\Unit;

use App\Services\QuotationCalculator;
use PHPUnit\Framework\TestCase;

class QuotationCalculationTest extends TestCase
{
    private QuotationCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new QuotationCalculator();
    }

    public function test_line_total_multiplies_price_and_quantity(): void
    {
        $this->assertEquals(3000.00, $this->calculator->lineTotal(1500.00, 2));
        $this->assertEquals(25999.50, $this->calculator->lineTotal(25999.50, 1));
    }

    public function test_line_total_rounds_to_two_decimals(): void
    {
        $this->assertEquals(33.34, $this->calculator->lineTotal(10, 3.334));
    }

    public function test_subtotal_sums_all_line_totals(): void
    {
        $items = [
            ['unit_price' => 1000, 'quantity' => 3],
            ['unit_price' => 25999.50, 'quantity' => 1],
        ];

        $this->assertEquals(28999.50, $this->calculator->subtotal($items));
    }

    public function test_tax_amount_is_zero_when_tax_disabled(): void
    {
        $this->assertEquals(0.0, $this->calculator->taxAmount(10000, false, 14));
    }

    public function test_tax_amount_applies_percentage_when_enabled(): void
    {
        $this->assertEquals(1400.00, $this->calculator->taxAmount(10000, true, 14));
    }

    public function test_grand_total_adds_subtotal_and_tax(): void
    {
        $this->assertEquals(11400.00, $this->calculator->grandTotal(10000, 1400));
    }

    public function test_totals_matches_spec_example(): void
    {
        // Spec #18 worked example: Subtotal 10,000 EGP, Tax 14% -> 1,400, Grand Total 11,400.
        $items = [['unit_price' => 10000, 'quantity' => 1]];

        $totals = $this->calculator->totals($items, true, 14);

        $this->assertEquals(10000.00, $totals['subtotal']);
        $this->assertEquals(1400.00, $totals['tax_amount']);
        $this->assertEquals(11400.00, $totals['grand_total']);
    }

    public function test_totals_with_tax_disabled_has_zero_tax_and_grand_equals_subtotal(): void
    {
        $items = [['unit_price' => 500, 'quantity' => 2]];

        $totals = $this->calculator->totals($items, false, 14);

        $this->assertEquals(1000.00, $totals['subtotal']);
        $this->assertEquals(0.0, $totals['tax_amount']);
        $this->assertEquals(1000.00, $totals['grand_total']);
    }

    public function test_totals_matches_real_regression_quotation(): void
    {
        // Mirrors the actual quotation produced during manual QA (Phase 8/13):
        // خدمة استشارية 1000x5 + لابتوب ديل XPS 25999.50x1, tax 14%.
        $items = [
            ['unit_price' => 1000, 'quantity' => 5],
            ['unit_price' => 25999.50, 'quantity' => 1],
        ];

        $totals = $this->calculator->totals($items, true, 14);

        $this->assertEquals(30999.50, $totals['subtotal']);
        $this->assertEquals(4339.93, $totals['tax_amount']);
        $this->assertEquals(35339.43, $totals['grand_total']);
    }
}
