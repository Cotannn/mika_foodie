<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">New order</p>
                <h1 class="page-title">Place your pickup order in 3 steps</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Choose when you want to pick up your order, enter any notes, then set the quantity for the items you want.
                </p>
            </div>
            <div class="page-actions">
                <a href="{{ route('menu.index') }}" class="btn-secondary">View menu</a>
                <a href="{{ route('orders.index') }}" class="btn-secondary">My orders</a>
            </div>
        </div>
    </x-slot>

    @php
        $defaultPickup = old('pickup_at', now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'));
    @endphp

    <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
        @csrf

        <section class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
            <div class="space-y-6">
                <div class="section-card">
                    <p class="tiny-label">Step 1</p>
                    <h2 class="mt-2 text-2xl font-semibold text-[var(--text)]">Choose your pickup time</h2>
                    <p class="mt-3 text-sm leading-6 text-stone-600">
                        Pick a date and time that works for you. You can leave notes if you need special packaging or pickup details.
                    </p>

                    <div class="mt-6 space-y-5">
                        <div>
                            <label for="pickup_at" class="field-label">Pickup date and time</label>
                            <input
                                id="pickup_at"
                                type="datetime-local"
                                name="pickup_at"
                                value="{{ $defaultPickup }}"
                                min="{{ now()->format('Y-m-d\TH:i') }}"
                                class="field-input"
                            />
                            <x-input-error :messages="$errors->get('pickup_at')" class="mt-2" />
                        </div>

                        <div>
                            <label for="notes" class="field-label">Order notes</label>
                            <textarea id="notes" name="notes" class="field-textarea" placeholder="Optional note for decoration, candles, packaging, or pickup instructions.">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <p class="tiny-label">Step 2</p>
                    <h2 class="mt-2 text-2xl font-semibold text-[var(--text)]">How to fill this form</h2>
                    <div class="mt-6 grid gap-3">
                        <div class="step-card">
                            <p class="tiny-label">A</p>
                            <p class="mt-2 text-sm font-semibold text-[var(--accent-dark)]">Leave quantity as `0` for items you do not want.</p>
                        </div>
                        <div class="step-card">
                            <p class="tiny-label">B</p>
                            <p class="mt-2 text-sm font-semibold text-[var(--accent-dark)]">Enter any number above `0` for the items you want to order.</p>
                        </div>
                        <div class="step-card">
                            <p class="tiny-label">C</p>
                            <p class="mt-2 text-sm font-semibold text-[var(--accent-dark)]">Submit the form once you have chosen at least one item.</p>
                        </div>
                    </div>
                </div>
            </div>

            <section class="section-card">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="tiny-label">Step 3</p>
                        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Choose your items</h2>
                    </div>
                    <x-input-error :messages="$errors->get('items')" class="text-left sm:text-right" />
                </div>

                <div class="mt-6 space-y-8">
                    @foreach ($products as $category => $items)
                        <div>
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                                <div>
                                    <p class="tiny-label">Category</p>
                                    <h3 class="mt-2 text-2xl font-semibold text-[var(--text)]">{{ $category }}</h3>
                                </div>
                                <span class="status-pill bg-stone-100 text-stone-700">{{ $items->count() }} items</span>
                            </div>

                            <div class="mt-4 grid gap-4 md:grid-cols-2">
                                @foreach ($items as $product)
                                    <article class="surface-muted">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <h4 class="text-xl font-semibold text-[var(--text)]">{{ $product->name }}</h4>
                                                <p class="mt-2 text-sm leading-6 text-stone-600">{{ $product->description }}</p>
                                            </div>
                                            <span class="text-sm font-semibold text-[var(--accent-dark)]">{{ $product->price_display }}</span>
                                        </div>

                                        <div class="mt-5 grid gap-4 sm:grid-cols-[1fr_130px] sm:items-end">
                                            <div class="helper-card">
                                                <p class="tiny-label">Prep time</p>
                                                <p class="mt-2 text-sm text-stone-700">About {{ $product->prep_time_minutes }} minutes</p>
                                            </div>
                                            <div>
                                                <label for="item-{{ $product->id }}" class="field-label">Quantity</label>
                                                <input
                                                    id="item-{{ $product->id }}"
                                                    type="number"
                                                    min="0"
                                                    name="items[{{ $product->id }}]"
                                                    value="{{ old('items.'.$product->id, 0) }}"
                                                    class="field-input text-center"
                                                />
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </section>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-stone-500">You only need to pick at least one item before submitting the order.</p>
            <button type="submit" class="btn-primary">
                Submit order
            </button>
        </div>
    </form>
</x-app-layout>
