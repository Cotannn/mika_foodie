<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(): View
    {
        return view('admin.inventory.index', [
            'ingredients' => Ingredient::query()->withCount('products')->orderBy('name')->get(),
            'recentMovements' => \App\Models\StockMovement::query()
                ->with(['ingredient', 'user', 'order'])
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateIngredient($request);
        $openingStock = (float) $validated['stock_quantity'];
        unset($validated['stock_quantity']);

        $ingredient = Ingredient::create([
            ...$validated,
            'stock_quantity' => 0,
        ]);

        $this->inventoryService->syncStockLevel(
            $ingredient,
            $openingStock,
            $request->user(),
            'Opening stock for new ingredient'
        );

        return redirect()
            ->route('admin.inventory.index')
            ->with('status', 'Ingredient added to inventory.');
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $this->validateIngredient($request);
        $newStockLevel = (float) $validated['stock_quantity'];

        $ingredient->update([
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'minimum_stock_level' => $validated['minimum_stock_level'],
            'cost_per_unit' => $validated['cost_per_unit'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->inventoryService->syncStockLevel(
            $ingredient,
            $newStockLevel,
            $request->user(),
            'Manual stock update for '.$ingredient->name
        );

        return redirect()
            ->route('admin.inventory.index')
            ->with('status', 'Inventory record updated.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $ingredient->delete();

        return redirect()
            ->route('admin.inventory.index')
            ->with('status', 'Ingredient removed from inventory.');
    }

    private function validateIngredient(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['required', 'numeric', 'min:0'],
            'minimum_stock_level' => ['required', 'numeric', 'min:0'],
            'cost_per_unit' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
