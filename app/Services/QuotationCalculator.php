<?php

namespace App\Services;

/**
 * The single source of truth for quotation math (line totals, subtotal,
 * tax, grand total) — used by the Create/Edit Livewire components, the
 * storing controller logic, and the document templates, so the number a
 * user sees while building a quotation always matches what gets persisted.
 */
class QuotationCalculator
{
    public function lineTotal(float $unitPrice, float $quantity): float
    {
        return round($unitPrice * $quantity, 2);
    }

    /**
     * @param  array<int, array{unit_price: float, quantity: float}>  $items
     */
    public function subtotal(array $items): float
    {
        return round(array_sum(array_map(
            fn (array $item) => $this->lineTotal((float) $item['unit_price'], (float) $item['quantity']),
            $items
        )), 2);
    }

    public function taxAmount(float $subtotal, bool $taxEnabled, float $taxRate): float
    {
        return $taxEnabled ? round($subtotal * $taxRate / 100, 2) : 0.0;
    }

    public function grandTotal(float $subtotal, float $taxAmount): float
    {
        return round($subtotal + $taxAmount, 2);
    }

    /**
     * @param  array<int, array{unit_price: float, quantity: float}>  $items
     * @return array{subtotal: float, tax_amount: float, grand_total: float}
     */
    public function totals(array $items, bool $taxEnabled, float $taxRate): array
    {
        $subtotal = $this->subtotal($items);
        $taxAmount = $this->taxAmount($subtotal, $taxEnabled, $taxRate);
        $grandTotal = $this->grandTotal($subtotal, $taxAmount);

        return [
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'grand_total' => $grandTotal,
        ];
    }
}
