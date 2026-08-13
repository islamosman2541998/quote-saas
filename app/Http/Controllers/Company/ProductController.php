<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->string('status')->toString() === 'active');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('company.products.index', compact('products'));
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('company.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Product::class);

        $validated = $this->validated($request);
        unset($validated['image']);

        $imagePath = $request->hasFile('image')
            ? $this->images->replace(null, $request->file('image'), 'companies/'.auth()->user()->company_id.'/products')
            : null;

        Product::create([
            ...$validated,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('company.products.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء المنتج بنجاح.' : 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('company.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $validated = $this->validated($request);
        unset($validated['image']);

        $imagePath = $product->image_path;

        if ($request->boolean('remove_image')) {
            $this->images->delete($imagePath);
            $imagePath = null;
        } elseif ($request->hasFile('image')) {
            $imagePath = $this->images->replace($imagePath, $request->file('image'), 'companies/'.$product->company_id.'/products');
        }

        $product->update([
            ...$validated,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('company.products.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث المنتج.' : 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $product->delete();

        return redirect()->route('company.products.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المنتج.' : 'Product deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'country_of_origin' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
