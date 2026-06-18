<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->latest()->paginate(8);

        return view('customer.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function create(): View
    {
        return view('customer.orders.create', [
            'products' => Product::query()
                ->where('is_available', true)
                ->orderBy('category')
                ->orderBy('name')
                ->get()
                ->groupBy('category'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pickup_at' => ['nullable', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $quantities = collect($validated['items'])
            ->map(fn (mixed $quantity) => (int) $quantity)
            ->filter(fn (int $quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Choose at least one menu item before placing an order.',
            ]);
        }

        $products = Product::query()
            ->whereIn('id', $quantities->keys())
            ->where('is_available', true)
            ->with('ingredients')
            ->get();

        if ($products->count() !== $quantities->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more selected products are no longer available.',
            ]);
        }

        $this->inventoryService->assertCartCanBeFulfilled($products, $quantities->all());

        $subtotal = $products->sum(fn (Product $product) => (float) $product->price * $quantities[$product->id]);

        $order = DB::transaction(function () use ($products, $quantities, $request, $subtotal, $validated) {
            $customer = $request->user();

            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => $this->nextOrderNumber(),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'customer_address' => $customer->address,
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_UNPAID,
                'pickup_at' => $validated['pickup_at'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'total' => $subtotal,
            ]);

            foreach ($products as $product) {
                $quantity = $quantities[$product->id];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_category' => $product->category,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->price * $quantity,
                ]);
            }

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Your order has been placed successfully.');
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($request->user()->isAdmin() || $request->user()->id === $order->user_id, 403);

        $order->load('items');

        return view('customer.orders.show', [
            'order' => $order,
        ]);
    }

    private function nextOrderNumber(): string
    {
        return 'MFB-'.now()->format('ymd').'-'.str_pad((string) ((Order::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT);
    }
}
