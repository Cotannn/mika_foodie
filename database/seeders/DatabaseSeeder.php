<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $inventoryService = app(InventoryService::class);

        $admin = User::factory()->create([
            'name' => 'Mika Admin',
            'email' => 'admin@mikafoodie.test',
            'role' => User::ROLE_ADMIN,
            'phone' => '01128470231',
            'address' => 'Mika Foodie Bakery HQ, Kuala Lumpur',
        ]);

        $customer = User::factory()->create([
            'name' => 'Aina Customer',
            'email' => 'customer@mikafoodie.test',
            'role' => User::ROLE_CUSTOMER,
            'phone' => '0123456789',
            'address' => 'No. 18, Jalan Mawar, Shah Alam',
        ]);

        $ingredients = collect([
            ['name' => 'Flour', 'unit' => 'g', 'stock_quantity' => 18000, 'minimum_stock_level' => 4000, 'cost_per_unit' => 0.01],
            ['name' => 'Sugar', 'unit' => 'g', 'stock_quantity' => 9000, 'minimum_stock_level' => 2500, 'cost_per_unit' => 0.02],
            ['name' => 'Butter', 'unit' => 'g', 'stock_quantity' => 7000, 'minimum_stock_level' => 1500, 'cost_per_unit' => 0.04],
            ['name' => 'Eggs', 'unit' => 'unit', 'stock_quantity' => 180, 'minimum_stock_level' => 40, 'cost_per_unit' => 0.60],
            ['name' => 'Milk', 'unit' => 'ml', 'stock_quantity' => 6000, 'minimum_stock_level' => 1200, 'cost_per_unit' => 0.01],
            ['name' => 'Chocolate Chips', 'unit' => 'g', 'stock_quantity' => 3500, 'minimum_stock_level' => 800, 'cost_per_unit' => 0.05],
            ['name' => 'Cream Cheese', 'unit' => 'g', 'stock_quantity' => 2200, 'minimum_stock_level' => 500, 'cost_per_unit' => 0.05],
            ['name' => 'Yeast', 'unit' => 'g', 'stock_quantity' => 700, 'minimum_stock_level' => 150, 'cost_per_unit' => 0.03],
        ])->mapWithKeys(function (array $ingredient) {
            $model = Ingredient::create($ingredient);

            return [$model->name => $model];
        });

        $products = collect([
            [
                'name' => 'Strawberry Celebration Cake',
                'category' => 'Cake',
                'description' => 'Signature layered cake with creamy frosting and a soft vanilla crumb.',
                'price' => 95.00,
                'prep_time_minutes' => 150,
                'is_available' => true,
                'is_featured' => true,
                'recipe' => ['Flour' => 600, 'Sugar' => 350, 'Butter' => 250, 'Eggs' => 6, 'Milk' => 220, 'Cream Cheese' => 180],
            ],
            [
                'name' => 'Classic Butter Cake',
                'category' => 'Cake',
                'description' => 'Moist butter cake that works for birthdays, tea time, and daily slices.',
                'price' => 48.00,
                'prep_time_minutes' => 120,
                'is_available' => true,
                'is_featured' => true,
                'recipe' => ['Flour' => 450, 'Sugar' => 220, 'Butter' => 250, 'Eggs' => 5, 'Milk' => 180],
            ],
            [
                'name' => 'Choco Chip Cookies Box',
                'category' => 'Pastry',
                'description' => 'A baked box of chewy cookies packed with premium chocolate chips.',
                'price' => 22.00,
                'prep_time_minutes' => 45,
                'is_available' => true,
                'is_featured' => true,
                'recipe' => ['Flour' => 250, 'Sugar' => 120, 'Butter' => 150, 'Eggs' => 2, 'Chocolate Chips' => 120],
            ],
            [
                'name' => 'Cinnamon Rolls',
                'category' => 'Bread',
                'description' => 'Soft rolls with buttery layers and bakery-style sweetness.',
                'price' => 18.00,
                'prep_time_minutes' => 90,
                'is_available' => true,
                'is_featured' => false,
                'recipe' => ['Flour' => 300, 'Sugar' => 80, 'Butter' => 100, 'Eggs' => 1, 'Milk' => 140, 'Yeast' => 12],
            ],
            [
                'name' => 'Red Velvet Cupcake Set',
                'category' => 'Dessert',
                'description' => 'Set of cupcakes topped with light cream cheese swirl for gifting or events.',
                'price' => 30.00,
                'prep_time_minutes' => 60,
                'is_available' => true,
                'is_featured' => false,
                'recipe' => ['Flour' => 220, 'Sugar' => 140, 'Butter' => 120, 'Eggs' => 2, 'Milk' => 120, 'Cream Cheese' => 100],
            ],
        ])->map(function (array $productData) use ($ingredients) {
            $recipe = $productData['recipe'];
            unset($productData['recipe']);

            $product = Product::create($productData);
            $product->ingredients()->sync(
                collect($recipe)->mapWithKeys(fn (float|int $quantity, string $name) => [
                    $ingredients[$name]->id => ['quantity_required' => $quantity],
                ])->all()
            );

            return $product->fresh('ingredients');
        });

        $createOrder = function (
            User $user,
            array $lines,
            string $status,
            string $paymentStatus,
            ?Carbon $pickupAt,
            ?string $notes = null,
            ?string $adminNotes = null
        ) use ($admin, $inventoryService, $products): void {
            $selectedProducts = $products->keyBy('name');
            $subtotal = collect($lines)->reduce(function (float $carry, int $quantity, string $productName) use ($selectedProducts) {
                return $carry + ((float) $selectedProducts[$productName]->price * $quantity);
            }, 0.0);

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'MFB-'.now()->format('ymd').'-'.str_pad((string) ((Order::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT),
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
                'customer_address' => $user->address,
                'status' => $status,
                'payment_status' => $paymentStatus,
                'pickup_at' => $pickupAt,
                'notes' => $notes,
                'admin_notes' => $adminNotes,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'created_at' => $pickupAt?->copy()->subDay() ?? now(),
                'updated_at' => now(),
            ]);

            foreach ($lines as $productName => $quantity) {
                $product = $selectedProducts[$productName];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_category' => $product->category,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->price * $quantity,
                ]);
            }

            if ($status === Order::STATUS_COMPLETED) {
                $inventoryService->applyOrderCompletion($order->fresh('items.product.ingredients'), $admin);
            }
        };

        $createOrder(
            $customer,
            ['Classic Butter Cake' => 1, 'Choco Chip Cookies Box' => 2],
            Order::STATUS_PENDING,
            Order::PAYMENT_UNPAID,
            now()->addDays(1)->setTime(16, 0),
            'Please write Happy Birthday on the cake.',
            'Customer requested evening pickup.',
        );

        $createOrder(
            $customer,
            ['Red Velvet Cupcake Set' => 1, 'Cinnamon Rolls' => 1],
            Order::STATUS_READY,
            Order::PAYMENT_UNPAID,
            now()->setTime(18, 30),
            'Pack separately for office team.',
            'Ready at counter.',
        );

        $createOrder(
            $customer,
            ['Strawberry Celebration Cake' => 1, 'Choco Chip Cookies Box' => 1],
            Order::STATUS_COMPLETED,
            Order::PAYMENT_PAID,
            now()->subDays(2)->setTime(15, 0),
            'Need candles included.',
            'Collected successfully.',
        );
    }
}
