<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'featuredProducts' => Product::query()
                ->where('is_available', true)
                ->where('is_featured', true)
                ->take(3)
                ->get(),
            'stats' => [
                'menu_items' => Product::query()->where('is_available', true)->count(),
                'completed_orders' => Order::query()->where('status', Order::STATUS_COMPLETED)->count(),
                'customers' => User::query()->where('role', User::ROLE_CUSTOMER)->count(),
            ],
        ]);
    }

    public function index(): View
    {
        $products = Product::query()
            ->where('is_available', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('catalogue.index', [
            'categories' => $products,
        ]);
    }
}
