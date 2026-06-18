<x-app-layout>
    <x-slot name="header">
        @if ($isAdmin)
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="tiny-label">Admin overview</p>
                    <h1 class="page-title">Run the bakery from one simple workspace</h1>
                    <p class="mt-3 page-copy max-w-2xl">
                        Start with the items that need attention, then move to orders, products, stock, or sales.
                    </p>
                </div>
                <div class="page-actions">
                    <a href="{{ route('admin.orders.index') }}" class="btn-primary">Open orders</a>
                    <a href="{{ route('admin.inventory.index') }}" class="btn-secondary">Check stock</a>
                </div>
            </div>
        @else
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="tiny-label">Customer home</p>
                    <h1 class="page-title">Everything you need is right here</h1>
                    <p class="mt-3 page-copy max-w-2xl">
                        Start a new order, review your latest pickup updates, or browse the menu again.
                    </p>
                </div>
                <div class="page-actions">
                    <a href="{{ route('orders.create') }}" class="btn-primary">Start a new order</a>
                    <a href="{{ route('menu.index') }}" class="btn-secondary">Browse menu</a>
                </div>
            </div>
        @endif
    </x-slot>

    @if ($isAdmin)
        @php
            $maxRevenue = max($dailyRevenue->max('amount') ?? 0, 1);
        @endphp

        <div class="space-y-6">
            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article class="simple-stat">
                    <p class="tiny-label">Open orders</p>
                    <p class="stat-value">{{ $metrics['open_orders'] }}</p>
                    <p class="mt-2 text-sm text-stone-600">Orders that still need staff action.</p>
                </article>
                <article class="simple-stat">
                    <p class="tiny-label">This month</p>
                    <p class="stat-value">RM {{ number_format($metrics['revenue_this_month'], 2) }}</p>
                    <p class="mt-2 text-sm text-stone-600">Revenue from paid completed orders.</p>
                </article>
                <article class="simple-stat">
                    <p class="tiny-label">Menu items</p>
                    <p class="stat-value">{{ $metrics['menu_items'] }}</p>
                    <p class="mt-2 text-sm text-stone-600">Products currently stored in the system.</p>
                </article>
                <article class="simple-stat">
                    <p class="tiny-label">Low stock alerts</p>
                    <p class="stat-value">{{ $metrics['low_stock_items'] }}</p>
                    <p class="mt-2 text-sm text-stone-600">Ingredients at or below minimum level.</p>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
                <div class="section-card">
                    <p class="tiny-label">Start here</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Quick actions for today</h2>
                    <div class="mt-6 grid gap-3">
                        <div class="step-card">
                            <p class="tiny-label">Step 1</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Review new and active orders</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">Check pending, confirmed, preparing, and ready-for-pickup orders first.</p>
                        </div>
                        <div class="step-card">
                            <p class="tiny-label">Step 2</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Resolve low stock items</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">Update ingredient quantities before they block new orders or product preparation.</p>
                        </div>
                        <div class="step-card">
                            <p class="tiny-label">Step 3</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Check sales progress</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">Use the sales report when you need a quick read on daily or monthly performance.</p>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="tiny-label">Needs attention</p>
                            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Low-stock ingredients</h2>
                        </div>
                        <a href="{{ route('admin.inventory.index') }}" class="text-sm font-semibold text-[var(--accent-dark)] transition hover:opacity-80">
                            Manage inventory
                        </a>
                    </div>

                    <div class="mt-6 space-y-3">
                        @forelse ($lowStockIngredients as $ingredient)
                            <div class="surface-muted">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <h3 class="text-lg font-semibold text-[var(--text)]">{{ $ingredient->name }}</h3>
                                        <p class="mt-1 text-sm text-stone-600">
                                            Minimum {{ number_format($ingredient->minimum_stock_level, 2) }} {{ $ingredient->unit }}
                                        </p>
                                    </div>
                                    <span class="status-pill bg-amber-100 text-amber-900">
                                        {{ number_format($ingredient->stock_quantity, 2) }} {{ $ingredient->unit }} left
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                No low-stock ingredients right now. Inventory levels look healthy.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
                <div class="section-card">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="tiny-label">Recent orders</p>
                            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Latest customer activity</h2>
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-[var(--accent-dark)] transition hover:opacity-80">
                            View all orders
                        </a>
                    </div>

                    <div class="mt-6 space-y-3">
                        @foreach ($recentOrders as $order)
                            @php
                                $statusClasses = match ($order->status) {
                                    'completed' => 'bg-emerald-100 text-emerald-900',
                                    'ready_for_pickup' => 'bg-sky-100 text-sky-900',
                                    'preparing' => 'bg-amber-100 text-amber-900',
                                    'cancelled' => 'bg-rose-100 text-rose-900',
                                    default => 'bg-stone-100 text-stone-700',
                                };
                            @endphp
                            <a href="{{ route('admin.orders.show', $order) }}" class="surface-muted block transition hover:bg-white">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-[var(--accent-dark)]">{{ $order->order_number }}</p>
                                        <h3 class="mt-1 text-lg font-semibold text-[var(--text)]">{{ $order->customer_name }}</h3>
                                        <p class="mt-1 text-sm text-stone-600">{{ $order->total_display }}</p>
                                    </div>
                                    <span class="status-pill {{ $statusClasses }}">{{ $order->status_label }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="section-card">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="tiny-label">Revenue snapshot</p>
                            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Last 7 days</h2>
                        </div>
                        <a href="{{ route('admin.reports.index') }}" class="text-sm font-semibold text-[var(--accent-dark)] transition hover:opacity-80">
                            Open full report
                        </a>
                    </div>

                    <div class="mt-6 space-y-4">
                        @foreach ($dailyRevenue as $day)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm font-semibold text-stone-600">
                                    <span>{{ $day['label'] }}</span>
                                    <span>RM {{ number_format($day['amount'], 2) }}</span>
                                </div>
                                <div class="h-3 rounded-full bg-stone-100">
                                    <div class="h-3 rounded-full bg-[var(--accent)]" style="width: {{ max(8, ($day['amount'] / $maxRevenue) * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 helper-card">
                        <p class="tiny-label">Menu reminder</p>
                        <p class="mt-2 text-sm text-stone-700">
                            {{ $featuredProducts->count() }} featured menu items are currently highlighted for customers.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    @else
        <div class="space-y-6">
            <section class="grid gap-4 md:grid-cols-3">
                <article class="simple-stat">
                    <p class="tiny-label">Active orders</p>
                    <p class="stat-value">{{ $metrics['active_orders'] }}</p>
                    <p class="mt-2 text-sm text-stone-600">Orders that are still being processed.</p>
                </article>
                <article class="simple-stat">
                    <p class="tiny-label">Total spent</p>
                    <p class="stat-value">RM {{ number_format($metrics['money_spent'], 2) }}</p>
                    <p class="mt-2 text-sm text-stone-600">Paid completed orders on your account.</p>
                </article>
                <article class="simple-stat">
                    <p class="tiny-label">Menu items</p>
                    <p class="stat-value">{{ $metrics['menu_items'] }}</p>
                    <p class="mt-2 text-sm text-stone-600">Products available for ordering today.</p>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-[0.85fr_1.15fr]">
                <div class="section-card">
                    <p class="tiny-label">Start here</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">What you can do next</h2>
                    <div class="mt-6 grid gap-3">
                        <div class="step-card">
                            <p class="tiny-label">1</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Place a new order</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">Pick your items, choose a pickup time, and submit the request.</p>
                        </div>
                        <div class="step-card">
                            <p class="tiny-label">2</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Track the status</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">Open any order to see whether it is pending, preparing, or ready for pickup.</p>
                        </div>
                        <div class="step-card">
                            <p class="tiny-label">3</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Update your profile</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">Keep your phone number and address current so the bakery can contact you easily.</p>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="tiny-label">Latest orders</p>
                            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Your recent pickup updates</h2>
                        </div>
                        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-[var(--accent-dark)] transition hover:opacity-80">
                            View all orders
                        </a>
                    </div>

                    <div class="mt-6 space-y-3">
                        @forelse ($recentOrders as $order)
                            @php
                                $statusClasses = match ($order->status) {
                                    'completed' => 'bg-emerald-100 text-emerald-900',
                                    'ready_for_pickup' => 'bg-sky-100 text-sky-900',
                                    'preparing' => 'bg-amber-100 text-amber-900',
                                    'cancelled' => 'bg-rose-100 text-rose-900',
                                    default => 'bg-stone-100 text-stone-700',
                                };
                            @endphp
                            <a href="{{ route('orders.show', $order) }}" class="surface-muted block transition hover:bg-white">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-[var(--accent-dark)]">{{ $order->order_number }}</p>
                                        <h3 class="mt-1 text-lg font-semibold text-[var(--text)]">{{ $order->status_label }}</h3>
                                        <p class="mt-1 text-sm text-stone-600">
                                            Pickup:
                                            {{ $order->pickup_at ? $order->pickup_at->format('d M Y, h:i A') : 'To be confirmed' }}
                                        </p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <span class="status-pill {{ $statusClasses }}">{{ $order->status_label }}</span>
                                        <p class="mt-2 text-sm font-semibold text-[var(--accent-dark)]">{{ $order->total_display }}</p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="empty-state">
                                You have not placed any orders yet. Start with the menu and submit your first pickup order when ready.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="section-card">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="tiny-label">Popular items</p>
                        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Easy picks to order again</h2>
                    </div>
                    <a href="{{ route('orders.create') }}" class="btn-primary">Create order</a>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <div class="surface-muted">
                            <p class="tiny-label">{{ $product->category }}</p>
                            <h3 class="mt-2 text-xl font-semibold text-[var(--text)]">{{ $product->name }}</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-600">{{ $product->description }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="font-semibold text-[var(--accent-dark)]">{{ $product->price_display }}</span>
                                <span class="text-sm text-stone-500">{{ $product->prep_time_minutes }} mins</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    @endif
</x-app-layout>
