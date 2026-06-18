<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">My orders</p>
                <h1 class="page-title">Track your bakery orders</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Open any order to check pickup time, payment status, and where it is in the bakery process.
                </p>
            </div>
            <div class="page-actions">
                <a href="{{ route('orders.create') }}" class="btn-primary">Place new order</a>
                <a href="{{ route('menu.index') }}" class="btn-secondary">Browse menu</a>
            </div>
        </div>
    </x-slot>

    <div class="section-card">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tiny-label">Order list</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">All of your pickup requests</h2>
            </div>
            <span class="status-pill bg-stone-100 text-stone-700">{{ $orders->total() }} orders</span>
        </div>

        <div class="mt-6 space-y-3">
            @forelse ($orders as $order)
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
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="space-y-2">
                            <p class="text-sm font-semibold text-[var(--accent-dark)]">{{ $order->order_number }}</p>
                            <h3 class="text-xl font-semibold text-[var(--text)]">{{ $order->status_label }}</h3>
                            <p class="text-sm text-stone-600">
                                Pickup:
                                {{ $order->pickup_at ? $order->pickup_at->format('d M Y, h:i A') : 'To be confirmed' }}
                            </p>
                        </div>
                        <div class="flex flex-col items-start gap-3 lg:items-end">
                            <span class="status-pill {{ $statusClasses }}">{{ $order->status_label }}</span>
                            <span class="text-lg font-semibold text-[var(--accent-dark)]">{{ $order->total_display }}</span>
                            <span class="text-sm text-stone-500">Payment: {{ $order->payment_label }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    You have not placed any orders yet. Start with the menu when you are ready to submit your first pickup request.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
