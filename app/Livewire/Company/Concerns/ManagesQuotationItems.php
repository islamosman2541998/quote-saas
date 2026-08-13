<?php

namespace App\Livewire\Company\Concerns;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Shared line-item behavior (add/remove/search/select product) between
 * CreateQuotation and EditQuotation — the two components differ in what
 * happens on submit, not in how the product rows behave.
 */
trait ManagesQuotationItems
{
    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    /** @var array<int, string> */
    public array $productSearches = [];

    public function productResults(int $index): Collection
    {
        $search = $this->productSearches[$index] ?? '';

        if ($search === '') {
            return collect();
        }

        return Product::query()->active()
            ->where('name', 'like', "%{$search}%")
            ->limit(8)
            ->get();
    }

    public function addItem(): void
    {
        $this->items[] = [
            'source' => 'existing',
            'product_id' => null,
            'product_name' => '',
            'country_of_origin' => '',
            'image_path' => null,
            'unit_price' => 0,
            'quantity' => 1,
        ];
        $this->productSearches[] = '';
    }

    public function removeItem(int $index): void
    {
        if (count($this->items) <= 1) {
            return;
        }

        unset($this->items[$index], $this->productSearches[$index]);
        $this->items = array_values($this->items);
        $this->productSearches = array_values($this->productSearches);
    }

    public function selectProduct(int $index, int $productId): void
    {
        $product = Product::find($productId);

        if (! $product) {
            return;
        }

        $this->items[$index]['source'] = 'existing';
        $this->items[$index]['product_id'] = $product->id;
        $this->items[$index]['product_name'] = $product->name;
        $this->items[$index]['country_of_origin'] = $product->country_of_origin ?? '';
        $this->items[$index]['image_path'] = $product->image_path;
        $this->items[$index]['unit_price'] = (float) $product->price;
        $this->productSearches[$index] = '';
    }

    public function setItemSource(int $index, string $source): void
    {
        $this->items[$index]['source'] = $source;
        $this->items[$index]['product_id'] = null;
        $this->items[$index]['product_name'] = '';
        $this->items[$index]['country_of_origin'] = '';
        $this->items[$index]['image_path'] = null;
        $this->items[$index]['unit_price'] = 0;
    }
}
