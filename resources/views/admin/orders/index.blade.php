<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">Orders</p>
                <h1 class="page-title">Manage customer orders</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Search by order number, customer name, or email, then open an order to update its status and payment.
                </p>
            </div>
            <div class="page-actions">
                <a href="{{ route('dashboard') }}" class="btn-secondary">Back to overview</a>
                <a href="{{ route('admin.reports.index') }}" class="btn-secondary">Sales report</a>
            </div>
        </div>
    </x-slot>

    <section class="section-card">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tiny-label">Filter orders</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Find the order you need</h2>
            </div>
            <div class="helper-card max-w-md">
                <p class="text-sm text-stone-700">Tip: start with active orders like pending, confirmed, preparing, and ready for pickup.</p>
            </div>
        </div>

        <form method="GET" class="mt-6 grid gap-4 lg:grid-cols-[1fr_240px_auto]">
            <div>
                <label for="search" class="field-label">Search orders</label>
                <input id="search" type="text" name="search" value="{{ request('search') }}" class="field-input" placeholder="Order number, customer name, or email" />
            </div>
            <div>
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field-select">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-3">
                <button type="submit" class="btn-primary">Apply</button>
                <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </section>

    <section class="section-card mt-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tiny-label">Results</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Customer orders</h2>
            </div>
            <span class="status-pill bg-stone-100 text-stone-700">{{ $orders->total() }} results</span>
        </div>

        <div class="table-shell mt-6 overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="table-head">
                        <th class="table-cell">Order</th>
                        <th class="table-cell">Customer</th>
                        <th class="table-cell">Status</th>
                        <th class="table-cell">Payment</th>
                        <th class="table-cell">Pickup</th>
                        <th class="table-cell">Total</th>
                        <th class="table-cell">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $statusClasses = match ($order->status) {
                                'completed' => 'bg-emerald-100 text-emerald-900',
                                'ready_for_pickup' => 'bg-sky-100 text-sky-900',
                                'preparing' => 'bg-amber-100 text-amber-900',
                                'cancelled' => 'bg-rose-100 text-rose-900',
                                default => 'bg-stone-100 text-stone-700',
                            };
                            $paymentClasses = $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-900' : 'bg-stone-100 text-stone-700';
                        @endphp
                        <tr class="soft-divider">
                            <td class="table-cell">
                                <p class="font-semibold text-[var(--accent-dark)]">{{ $order->order_number }}</p>
                                <p class="mt-1 text-xs text-stone-500">{{ $order->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="table-cell">
                                <p class="font-semibold text-stone-700">{{ $order->customer_name }}</p>
                                <p class="mt-1 text-xs text-stone-500">{{ $order->customer_email }}</p>
                            </td>
                            <td class="table-cell"><span class="status-pill {{ $statusClasses }}">{{ $order->status_label }}</span></td>
                            <td class="table-cell"><span class="status-pill {{ $paymentClasses }}">{{ $order->payment_label }}</span></td>
                            <td class="table-cell">{{ $order->pickup_at ? $order->pickup_at->format('d M Y, h:i A') : 'Pending' }}</td>
                            <td class="table-cell font-semibold text-[var(--accent-dark)]">{{ $order->total_display }}</td>
                            <td class="table-cell">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-secondary">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-cell text-center text-stone-500">No orders matched your current filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </section>
</x-app-layout>
