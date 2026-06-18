<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->with('ingredients')->latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(),
            'ingredients' => Ingredient::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product = Product::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'prep_time_minutes' => $validated['prep_time_minutes'],
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $this->syncIngredients($product, $validated['ingredients'] ?? []);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Menu item created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load('ingredients');

        return view('admin.products.edit', [
            'product' => $product,
            'ingredients' => Ingredient::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'prep_time_minutes' => $validated['prep_time_minutes'],
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $this->syncIngredients($product, $validated['ingredients'] ?? []);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Menu item updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Menu item deleted.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'prep_time_minutes' => ['required', 'integer', 'min:1'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function syncIngredients(Product $product, array $ingredients): void
    {
        $product->ingredients()->sync(
            collect($ingredients)
                ->filter(fn (mixed $quantity) => is_numeric($quantity) && (float) $quantity > 0)
                ->mapWithKeys(fn (mixed $quantity, mixed $ingredientId) => [
                    (int) $ingredientId => ['quantity_required' => (float) $quantity],
                ])->all()
        );
    }
}
