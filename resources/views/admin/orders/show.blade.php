<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">Order record</p>
                <h1 class="page-title">{{ $order->order_number }}</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Review customer details, update status and payment, then save the order once everything is correct.
                </p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Back to orders</a>
        </div>
    </x-slot>

    @php
        $statusClasses = match ($order->status) {
            'completed' => 'bg-emerald-100 text-emerald-900',
            'ready_for_pickup' => 'bg-sky-100 text-sky-900',
            'preparing' => 'bg-amber-100 text-amber-900',
            'cancelled' => 'bg-rose-100 text-rose-900',
            default => 'bg-stone-100 text-stone-700',
        };
    @endphp

    <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <section class="section-card">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="tiny-label">Customer details</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">{{ $order->customer_name }}</h2>
                </div>
                <span class="status-pill {{ $statusClasses }}">{{ $order->status_label }}</span>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div class="surface-muted">
                    <p class="tiny-label">Email</p>
                    <p class="mt-3 text-sm font-semibold text-stone-700">{{ $order->customer_email }}</p>
                </div>
                <div class="surface-muted">
                    <p class="tiny-label">Phone</p>
                    <p class="mt-3 text-sm font-semibold text-stone-700">{{ $order->customer_phone ?: 'Not provided' }}</p>
                </div>
            </div>

            <div class="surface-muted mt-4">
                <p class="tiny-label">Address</p>
                <p class="mt-3 text-sm leading-6 text-stone-600">{{ $order->customer_address ?: 'Not provided' }}</p>
            </div>

            @if ($order->notes)
                <div class="surface-muted mt-4">
                    <p class="tiny-label">Customer notes</p>
                    <p class="mt-3 text-sm leading-6 text-stone-600">{{ $order->notes }}</p>
                </div>
            @endif

            <div class="mt-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="tiny-label">Order items</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[var(--text)]">Products in this order</h3>
                    </div>
                    <span class="status-pill bg-stone-100 text-stone-700">{{ $order->items->count() }} items</span>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach ($order->items as $item)
                        <div class="surface-muted">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="tiny-label">{{ $item->product_category }}</p>
                                    <h4 class="mt-2 text-xl font-semibold text-[var(--text)]">{{ $item->product_name }}</h4>
                                    <p class="mt-2 text-sm text-stone-600">Quantity: {{ $item->quantity }}</p>
                                </div>
                                <span class="text-sm font-semibold text-[var(--accent-dark)]">RM {{ number_format($item->line_total, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-card">
            <p class="tiny-label">Admin update</p>
            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Save the latest order status</h2>

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div class="helper-card">
                    <p class="text-sm text-stone-700">
                        Tip: once an order is marked as completed, the system deducts stock automatically and the order cannot be moved backward.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="status" class="field-label">Order status</label>
                        <select id="status" name="status" class="field-select">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div>
                        <label for="payment_status" class="field-label">Payment status</label>
                        <select id="payment_status" name="payment_status" class="field-select">
                            @foreach ($paymentStatuses as $paymentStatus)
                                <option value="{{ $paymentStatus }}" @selected(old('payment_status', $order->payment_status) === $paymentStatus)>{{ str($paymentStatus)->replace('_', ' ')->title() }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('payment_status')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label for="pickup_at" class="field-label">Pickup time</label>
                    <input
                        id="pickup_at"
                        type="datetime-local"
                        name="pickup_at"
                        class="field-input"
                        value="{{ old('pickup_at', $order->pickup_at ? $order->pickup_at->format('Y-m-d\TH:i') : '') }}"
                    />
                    <x-input-error :messages="$errors->get('pickup_at')" class="mt-2" />
                </div>

                <div>
                    <label for="admin_notes" class="field-label">Admin notes</label>
                    <textarea id="admin_notes" name="admin_notes" class="field-textarea" placeholder="Optional internal notes for staff.">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                    <x-input-error :messages="$errors->get('admin_notes')" class="mt-2" />
                </div>

                <div class="surface-muted">
                    <div class="flex items-center justify-between">
                        <span class="tiny-label">Order total</span>
                        <span class="text-2xl font-semibold text-[var(--accent-dark)]">{{ $order->total_display }}</span>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Save changes</button>
                </div>
            </form>

            <div class="soft-divider mt-8 pt-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="tiny-label">Stock log</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[var(--text)]">Inventory movements linked to this order</h3>
                    </div>
                    <span class="status-pill bg-stone-100 text-stone-700">{{ $order->stockMovements->count() }} entries</span>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse ($order->stockMovements as $movement)
                        <div class="surface-muted">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-[var(--text)]">{{ $movement->ingredient?->name }}</p>
                                    <p class="mt-1 text-sm text-stone-600">{{ $movement->note }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-rose-700">-{{ number_format($movement->quantity, 2) }}</p>
                                    <p class="mt-1 text-xs text-stone-500">Balance {{ number_format($movement->balance_after, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            No stock deduction has been recorded for this order yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
