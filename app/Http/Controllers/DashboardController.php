<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        if ($user->isAdmin()) {
            $monthStart = now()->startOfMonth();
            $monthEnd = now()->endOfMonth();

            $metrics = [
                'open_orders' => Order::query()
                    ->whereIn('status', [
                        Order::STATUS_PENDING,
                        Order::STATUS_CONFIRMED,
                        Order::STATUS_PREPARING,
                        Order::STATUS_READY,
                    ])->count(),
                'revenue_this_month' => Order::query()
                    ->where('status', Order::STATUS_COMPLETED)
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('total'),
                'menu_items' => Product::count(),
                'low_stock_items' => Ingredient::query()
                    ->whereColumn('stock_quantity', '<=', 'minimum_stock_level')
                    ->count(),
            ];

            $dailyRevenue = $this->buildDailyRevenue();

            return view('dashboard', [
                'isAdmin' => true,
                'metrics' => $metrics,
                'recentOrders' => Order::query()->latest()->take(5)->get(),
                'lowStockIngredients' => Ingredient::query()
                    ->whereColumn('stock_quantity', '<=', 'minimum_stock_level')
                    ->orderBy('stock_quantity')
                    ->take(5)
                    ->get(),
                'featuredProducts' => Product::query()->where('is_featured', true)->take(4)->get(),
                'dailyRevenue' => $dailyRevenue,
            ]);
        }

        $activeStatuses = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARING,
            Order::STATUS_READY,
        ];

        return view('dashboard', [
            'isAdmin' => false,
            'metrics' => [
                'active_orders' => $user->orders()->whereIn('status', $activeStatuses)->count(),
                'orders_total' => $user->orders()->count(),
                'money_spent' => $user->orders()
                    ->where('status', Order::STATUS_COMPLETED)
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->sum('total'),
                'menu_items' => Product::query()->where('is_available', true)->count(),
            ],
            'recentOrders' => $user->orders()->latest()->take(5)->get(),
            'featuredProducts' => Product::query()
                ->where('is_available', true)
                ->where('is_featured', true)
                ->take(4)
                ->get(),
            'dailyRevenue' => collect(),
            'lowStockIngredients' => collect(),
        ]);
    }

    private function buildDailyRevenue(): Collection
    {
        return collect(range(6, 0))->map(function (int $daysAgo): array {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->format('D'),
                'amount' => (float) Order::query()
                    ->where('status', Order::STATUS_COMPLETED)
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->whereBetween('created_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                    ->sum('total'),
            ];
        });
    }
}
