<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">Order details</p>
                <h1 class="page-title">{{ $order->order_number }}</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Review the latest status, pickup details, and the items included in this order.
                </p>
            </div>
            <a href="{{ route('orders.index') }}" class="btn-secondary">Back to my orders</a>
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
        $statusMessage = match ($order->status) {
            'pending' => 'Your order has been received and is waiting for bakery review.',
            'confirmed' => 'The bakery has confirmed your order and will prepare it for pickup.',
            'preparing' => 'Your order is currently being prepared.',
            'ready_for_pickup' => 'Your order is ready. You can head to the bakery for pickup.',
            'completed' => 'This order has already been collected and completed.',
            'cancelled' => 'This order has been cancelled. Contact the bakery if you need help.',
            default => 'Track this order here for the latest update.',
        };
        $steps = [
            'pending' => 'Order received',
            'confirmed' => 'Confirmed',
            'preparing' => 'In preparation',
            'ready_for_pickup' => 'Ready for pickup',
            'completed' => 'Completed',
        ];
        $currentIndex = array_search($order->status, array_keys($steps), true);
    @endphp

    <div class="grid gap-6 xl:grid-cols-[1fr_0.95fr]">
        <section class="section-card">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="tiny-label">Current status</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">{{ $order->status_label }}</h2>
                </div>
                <span class="status-pill {{ $statusClasses }}">{{ $order->status_label }}</span>
            </div>

            <div class="helper-card mt-6">
                <p class="text-sm text-stone-700">{{ $statusMessage }}</p>
            </div>

            @if ($order->status !== 'cancelled')
                <div class="mt-6 grid gap-3 md:grid-cols-5">
                    @foreach ($steps as $key => $label)
                        @php
                            $stepIndex = array_search($key, array_keys($steps), true);
                            $active = $currentIndex !== false && $stepIndex <= $currentIndex;
                        @endphp
                        <div class="step-card {{ $active ? 'border-rose-200 bg-[var(--accent-soft)]' : '' }}">
                            <p class="tiny-label">{{ sprintf('%02d', $loop->iteration) }}</p>
                            <p class="mt-2 text-sm font-semibold {{ $active ? 'text-[var(--accent-dark)]' : 'text-stone-500' }}">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div class="surface-muted">
                    <p class="tiny-label">Pickup time</p>
                    <p class="mt-3 text-lg font-semibold text-[var(--text)]">
                        {{ $order->pickup_at ? $order->pickup_at->format('d M Y, h:i A') : 'To be confirmed by bakery' }}
                    </p>
                </div>
                <div class="surface-muted">
                    <p class="tiny-label">Payment</p>
                    <p class="mt-3 text-lg font-semibold text-[var(--text)]">{{ $order->payment_label }}</p>
                    <p class="mt-2 text-sm text-stone-600">{{ $order->total_display }}</p>
                </div>
            </div>

            @if ($order->notes)
                <div class="surface-muted mt-4">
                    <p class="tiny-label">Your notes</p>
                    <p class="mt-3 text-sm leading-6 text-stone-600">{{ $order->notes }}</p>
                </div>
            @endif

            @if ($order->admin_notes)
                <div class="surface-muted mt-4">
                    <p class="tiny-label">Bakery notes</p>
                    <p class="mt-3 text-sm leading-6 text-stone-600">{{ $order->admin_notes }}</p>
                </div>
            @endif
        </section>

        <section class="section-card">
            <p class="tiny-label">Order summary</p>
            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Items in this order</h2>

            <div class="mt-6 space-y-3">
                @foreach ($order->items as $item)
                    <div class="surface-muted">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="tiny-label">{{ $item->product_category }}</p>
                                <h3 class="mt-2 text-xl font-semibold text-[var(--text)]">{{ $item->product_name }}</h3>
                                <p class="mt-2 text-sm text-stone-600">Quantity: {{ $item->quantity }}</p>
                            </div>
                            <span class="text-sm font-semibold text-[var(--accent-dark)]">RM {{ number_format($item->line_total, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="soft-divider mt-6 pt-6">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold uppercase tracking-[0.14em] text-stone-500">Total</span>
                    <span class="text-2xl font-semibold text-[var(--accent-dark)]">{{ $order->total_display }}</span>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
