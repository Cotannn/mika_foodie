<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesReportController extends Controller
{
    public function index(): View
    {
        $paidCompletedOrders = Order::query()
            ->where('status', Order::STATUS_COMPLETED)
            ->where('payment_status', Order::PAYMENT_PAID);

        $metrics = [
            'revenue_total' => (clone $paidCompletedOrders)->sum('total'),
            'revenue_today' => (clone $paidCompletedOrders)
                ->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()])
                ->sum('total'),
            'revenue_this_month' => (clone $paidCompletedOrders)
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total'),
            'completed_orders' => (clone $paidCompletedOrders)->count(),
        ];

        $dailyRevenue = collect(range(6, 0))->map(function (int $daysAgo): array {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->format('D, d M'),
                'amount' => (float) Order::query()
                    ->where('status', Order::STATUS_COMPLETED)
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->whereBetween('created_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                    ->sum('total'),
            ];
        });

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as units_sold'), DB::raw('SUM(order_items.line_total) as revenue'))
            ->where('orders.status', Order::STATUS_COMPLETED)
            ->where('orders.payment_status', Order::PAYMENT_PAID)
            ->groupBy('order_items.product_name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        $monthlyRevenue = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $date = now()->subMonths($monthsAgo);

            return [
                'label' => $date->format('M Y'),
                'amount' => (float) Order::query()
                    ->where('status', Order::STATUS_COMPLETED)
                    ->where('payment_status', Order::PAYMENT_PAID)
                    ->whereBetween('created_at', [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()])
                    ->sum('total'),
            ];
        });

        return view('admin.reports.index', [
            'metrics' => $metrics,
            'dailyRevenue' => $dailyRevenue,
            'topProducts' => $topProducts,
            'monthlyRevenue' => $monthlyRevenue,
        ]);
    }
}
