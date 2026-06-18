<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">Reports</p>
                <h1 class="page-title">Read sales performance quickly</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Use this page for a simple summary of revenue, completed orders, and top-selling products.
                </p>
            </div>
            <div class="page-actions">
                <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Back to orders</a>
                <a href="{{ route('dashboard') }}" class="btn-secondary">Overview</a>
            </div>
        </div>
    </x-slot>

    @php
        $maxDayRevenue = max($dailyRevenue->max('amount') ?? 0, 1);
        $maxMonthRevenue = max($monthlyRevenue->max('amount') ?? 0, 1);
    @endphp

    <div class="space-y-6">
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="simple-stat">
                <p class="tiny-label">Total revenue</p>
                <p class="stat-value">RM {{ number_format($metrics['revenue_total'], 2) }}</p>
                <p class="mt-2 text-sm text-stone-600">Revenue from all paid completed orders.</p>
            </article>
            <article class="simple-stat">
                <p class="tiny-label">Today</p>
                <p class="stat-value">RM {{ number_format($metrics['revenue_today'], 2) }}</p>
                <p class="mt-2 text-sm text-stone-600">Revenue recorded since the start of today.</p>
            </article>
            <article class="simple-stat">
                <p class="tiny-label">This month</p>
                <p class="stat-value">RM {{ number_format($metrics['revenue_this_month'], 2) }}</p>
                <p class="mt-2 text-sm text-stone-600">Paid completed orders in the current month.</p>
            </article>
            <article class="simple-stat">
                <p class="tiny-label">Completed orders</p>
                <p class="stat-value">{{ $metrics['completed_orders'] }}</p>
                <p class="mt-2 text-sm text-stone-600">Orders counted in the revenue report.</p>
            </article>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1fr_1fr]">
            <div class="section-card">
                <p class="tiny-label">Daily trend</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Last 7 days</h2>

                <div class="mt-6 space-y-4">
                    @foreach ($dailyRevenue as $day)
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm font-semibold text-stone-600">
                                <span>{{ $day['label'] }}</span>
                                <span>RM {{ number_format($day['amount'], 2) }}</span>
                            </div>
                            <div class="h-4 rounded-full bg-stone-100">
                                <div class="h-4 rounded-full bg-[var(--accent)]" style="width: {{ max(8, ($day['amount'] / $maxDayRevenue) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="section-card">
                <p class="tiny-label">Monthly trend</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Last 6 months</h2>

                <div class="mt-6 space-y-4">
                    @foreach ($monthlyRevenue as $month)
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm font-semibold text-stone-600">
                                <span>{{ $month['label'] }}</span>
                                <span>RM {{ number_format($month['amount'], 2) }}</span>
                            </div>
                            <div class="h-4 rounded-full bg-stone-100">
                                <div class="h-4 rounded-full bg-gradient-to-r from-[var(--accent-soft)] to-[var(--accent-dark)]" style="width: {{ max(8, ($month['amount'] / $maxMonthRevenue) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-card">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="tiny-label">Top products</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Best performing menu items</h2>
                </div>
                <span class="status-pill bg-stone-100 text-stone-700">{{ $topProducts->count() }} ranked items</span>
            </div>

            <div class="table-shell mt-6 overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="table-head">
                            <th class="table-cell">Product</th>
                            <th class="table-cell">Units sold</th>
                            <th class="table-cell">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topProducts as $product)
                            <tr class="soft-divider">
                                <td class="table-cell font-semibold text-[var(--text)]">{{ $product->product_name }}</td>
                                <td class="table-cell">{{ $product->units_sold }}</td>
                                <td class="table-cell font-semibold text-[var(--accent-dark)]">RM {{ number_format($product->revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="table-cell text-center text-stone-500">No completed paid orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
