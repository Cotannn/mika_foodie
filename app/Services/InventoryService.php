<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function assertCartCanBeFulfilled(EloquentCollection $products, array $quantities): void
    {
        $requirements = $this->requirementsFromProducts($products, $quantities);

        $this->assertRequirementsInStock($requirements);
    }

    public function applyOrderCompletion(Order $order, ?User $actor = null): void
    {
        $order->loadMissing('items.product.ingredients');

        if ($order->stockMovements()->exists()) {
            return;
        }

        DB::transaction(function () use ($actor, $order): void {
            $requirements = $this->requirementsFromOrder($order);

            foreach ($requirements as $requirement) {
                $ingredient = Ingredient::query()
                    ->lockForUpdate()
                    ->findOrFail($requirement['ingredient_id']);

                $requiredQuantity = round((float) $requirement['quantity'], 2);

                if ((float) $ingredient->stock_quantity < $requiredQuantity) {
                    throw ValidationException::withMessages([
                        'status' => [
                            "Not enough {$ingredient->name} stock to complete this order.",
                        ],
                    ]);
                }
            }

            foreach ($requirements as $requirement) {
                $ingredient = Ingredient::query()
                    ->lockForUpdate()
                    ->findOrFail($requirement['ingredient_id']);

                $requiredQuantity = round((float) $requirement['quantity'], 2);
                $ingredient->stock_quantity = round((float) $ingredient->stock_quantity - $requiredQuantity, 2);
                $ingredient->save();

                StockMovement::create([
                    'ingredient_id' => $ingredient->id,
                    'user_id' => $actor?->id,
                    'order_id' => $order->id,
                    'type' => 'out',
                    'quantity' => $requiredQuantity,
                    'balance_after' => $ingredient->stock_quantity,
                    'note' => 'Stock used for order '.$order->order_number,
                ]);
            }
        });
    }

    public function syncStockLevel(Ingredient $ingredient, float $newQuantity, ?User $actor = null, ?string $note = null): void
    {
        DB::transaction(function () use ($actor, $ingredient, $newQuantity, $note): void {
            $lockedIngredient = Ingredient::query()->lockForUpdate()->findOrFail($ingredient->id);
            $difference = round($newQuantity - (float) $lockedIngredient->stock_quantity, 2);

            $lockedIngredient->stock_quantity = round($newQuantity, 2);
            $lockedIngredient->save();

            if ($difference === 0.0) {
                return;
            }

            StockMovement::create([
                'ingredient_id' => $lockedIngredient->id,
                'user_id' => $actor?->id,
                'type' => $difference > 0 ? 'in' : 'out',
                'quantity' => abs($difference),
                'balance_after' => $lockedIngredient->stock_quantity,
                'note' => $note ?? 'Manual stock adjustment',
            ]);
        });
    }

    private function requirementsFromProducts(EloquentCollection $products, array $quantities): Collection
    {
        $requirements = collect();

        foreach ($products as $product) {
            $quantity = (int) ($quantities[$product->id] ?? 0);

            if ($quantity <= 0) {
                continue;
            }

            foreach ($product->ingredients as $ingredient) {
                $requiredQuantity = round((float) $ingredient->pivot->quantity_required * $quantity, 2);

                if ($requiredQuantity <= 0) {
                    continue;
                }

                $existing = $requirements->get($ingredient->id, [
                    'ingredient_id' => $ingredient->id,
                    'name' => $ingredient->name,
                    'stock_quantity' => (float) $ingredient->stock_quantity,
                    'quantity' => 0,
                ]);

                $existing['quantity'] += $requiredQuantity;

                $requirements->put($ingredient->id, $existing);
            }
        }

        return $requirements->values();
    }

    private function requirementsFromOrder(Order $order): Collection
    {
        $requirements = collect();

        foreach ($order->items as $item) {
            if (! $item->product) {
                continue;
            }

            foreach ($item->product->ingredients as $ingredient) {
                $requiredQuantity = round((float) $ingredient->pivot->quantity_required * (int) $item->quantity, 2);

                if ($requiredQuantity <= 0) {
                    continue;
                }

                $existing = $requirements->get($ingredient->id, [
                    'ingredient_id' => $ingredient->id,
                    'quantity' => 0,
                ]);

                $existing['quantity'] += $requiredQuantity;

                $requirements->put($ingredient->id, $existing);
            }
        }

        return $requirements->values();
    }

    private function assertRequirementsInStock(Collection $requirements): void
    {
        $messages = $requirements
            ->filter(fn (array $requirement) => $requirement['stock_quantity'] < $requirement['quantity'])
            ->map(fn (array $requirement) => "{$requirement['name']} is low in stock for this order.")
            ->values()
            ->all();

        if ($messages !== []) {
            throw ValidationException::withMessages([
                'items' => $messages,
            ]);
        }
    }
}
