<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">Inventory</p>
                <h1 class="page-title">Keep ingredient stock easy to manage</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Add new ingredients, update current stock, and review the latest movement history from one page.
                </p>
            </div>
            <span class="status-pill bg-amber-100 text-amber-900">
                {{ $ingredients->where(fn ($ingredient) => $ingredient->is_low_stock)->count() }} low-stock alerts
            </span>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <section class="section-card">
            <p class="tiny-label">Add ingredient</p>
            <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Create a stock record</h2>

            <div class="helper-card mt-6">
                <p class="text-sm text-stone-700">Use this form when you want to add a brand new ingredient to the inventory list.</p>
            </div>

            <form method="POST" action="{{ route('admin.inventory.store') }}" class="mt-6 grid gap-5">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="name" class="field-label">Ingredient name</label>
                        <input id="name" name="name" type="text" class="field-input" value="{{ old('name') }}" required />
                    </div>
                    <div>
                        <label for="unit" class="field-label">Unit</label>
                        <input id="unit" name="unit" type="text" class="field-input" value="{{ old('unit') }}" placeholder="g, ml, unit" required />
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <div>
                        <label for="stock_quantity" class="field-label">Opening stock</label>
                        <input id="stock_quantity" name="stock_quantity" type="number" step="0.01" min="0" class="field-input" value="{{ old('stock_quantity', 0) }}" required />
                    </div>
                    <div>
                        <label for="minimum_stock_level" class="field-label">Minimum stock</label>
                        <input id="minimum_stock_level" name="minimum_stock_level" type="number" step="0.01" min="0" class="field-input" value="{{ old('minimum_stock_level', 0) }}" required />
                    </div>
                    <div>
                        <label for="cost_per_unit" class="field-label">Cost per unit (RM)</label>
                        <input id="cost_per_unit" name="cost_per_unit" type="number" step="0.01" min="0" class="field-input" value="{{ old('cost_per_unit', 0) }}" required />
                    </div>
                </div>

                <div>
                    <label for="notes" class="field-label">Notes</label>
                    <textarea id="notes" name="notes" class="field-textarea" placeholder="Optional storage or supplier notes.">{{ old('notes') }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Add ingredient</button>
                </div>
            </form>
        </section>

        <section class="section-card">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="tiny-label">Recent activity</p>
                    <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Latest stock movement</h2>
                </div>
                <span class="status-pill bg-stone-100 text-stone-700">{{ $recentMovements->count() }} entries</span>
            </div>

            <div class="mt-6 space-y-3">
                @forelse ($recentMovements as $movement)
                    <div class="surface-muted">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-[var(--text)]">{{ $movement->ingredient?->name }}</p>
                                <p class="mt-1 text-sm text-stone-600">{{ $movement->note }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold {{ $movement->type === 'in' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $movement->type === 'in' ? '+' : '-' }}{{ number_format($movement->quantity, 2) }}
                                </p>
                                <p class="mt-1 text-xs text-stone-500">Balance {{ number_format($movement->balance_after, 2) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">No stock movement recorded yet.</div>
                @endforelse
            </div>
        </section>
    </div>

    <section class="section-card mt-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tiny-label">Current stock</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Update ingredient levels</h2>
            </div>
            <span class="status-pill bg-stone-100 text-stone-700">{{ $ingredients->count() }} ingredients</span>
        </div>

        <div class="mt-6 space-y-4">
            @foreach ($ingredients as $ingredient)
                <div class="rounded-3xl border border-[var(--line)] bg-[var(--surface-soft)] px-5 py-5">
                    <form method="POST" action="{{ route('admin.inventory.update', $ingredient) }}">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                            <div class="xl:w-64">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-2xl font-semibold text-[var(--text)]">{{ $ingredient->name }}</h3>
                                    @if ($ingredient->is_low_stock)
                                        <span class="status-pill bg-amber-100 text-amber-900">Low stock</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-stone-600">{{ $ingredient->products_count }} linked recipe(s)</p>
                            </div>

                            <div class="grid flex-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
                                <div>
                                    <label class="field-label">Name</label>
                                    <input name="name" type="text" value="{{ old('name', $ingredient->name) }}" class="field-input" required />
                                </div>
                                <div>
                                    <label class="field-label">Unit</label>
                                    <input name="unit" type="text" value="{{ old('unit', $ingredient->unit) }}" class="field-input" required />
                                </div>
                                <div>
                                    <label class="field-label">Current stock</label>
                                    <input name="stock_quantity" type="number" step="0.01" min="0" value="{{ old('stock_quantity', $ingredient->stock_quantity) }}" class="field-input" required />
                                </div>
                                <div>
                                    <label class="field-label">Minimum stock</label>
                                    <input name="minimum_stock_level" type="number" step="0.01" min="0" value="{{ old('minimum_stock_level', $ingredient->minimum_stock_level) }}" class="field-input" required />
                                </div>
                                <div>
                                    <label class="field-label">Cost / unit</label>
                                    <input name="cost_per_unit" type="number" step="0.01" min="0" value="{{ old('cost_per_unit', $ingredient->cost_per_unit) }}" class="field-input" required />
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="field-label">Notes</label>
                            <textarea name="notes" class="field-textarea">{{ old('notes', $ingredient->notes) }}</textarea>
                        </div>

                        <div class="mt-5 flex flex-wrap justify-end gap-3">
                            <button type="submit" class="btn-primary">Save ingredient</button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.inventory.destroy', $ingredient) }}" onsubmit="return confirm('Delete this ingredient?')" class="mt-3 flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Delete ingredient</button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
