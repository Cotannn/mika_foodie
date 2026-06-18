<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderManagementController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
            ->when($request->string('search')->toString(), function ($query, string $search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load('items', 'stockMovements.ingredient');

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'paymentStatuses' => Order::PAYMENT_STATUSES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'payment_status' => ['required', Rule::in(Order::PAYMENT_STATUSES)],
            'pickup_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($order->status === Order::STATUS_COMPLETED && $validated['status'] !== Order::STATUS_COMPLETED) {
            return back()->withErrors([
                'status' => 'Completed orders cannot be moved back because stock has already been deducted.',
            ]);
        }

        DB::transaction(function () use ($validated, $request, $order): void {
            $previousStatus = $order->status;

            $order->update($validated);

            if ($previousStatus !== Order::STATUS_COMPLETED && $order->status === Order::STATUS_COMPLETED) {
                $this->inventoryService->applyOrderCompletion($order->fresh('items.product.ingredients'), $request->user());
            }
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', 'Order updated successfully.');
    }
}
