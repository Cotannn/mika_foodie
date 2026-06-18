<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="tiny-label">Products</p>
                <h1 class="page-title">Manage menu items</h1>
                <p class="mt-3 page-copy max-w-2xl">
                    Add new products, update pricing and prep time, or turn availability on and off when needed.
                </p>
            </div>
            <div class="page-actions">
                <a href="{{ route('admin.products.create') }}" class="btn-primary">Add menu item</a>
                <a href="{{ route('menu.index') }}" class="btn-secondary">View customer menu</a>
            </div>
        </div>
    </x-slot>

    <div class="section-card">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tiny-label">Menu list</p>
                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Current bakery products</h2>
            </div>
            <span class="status-pill bg-stone-100 text-stone-700">{{ $products->total() }} items</span>
        </div>

        <div class="mt-6 grid gap-4 lg:grid-cols-2">
            @foreach ($products as $product)
                <article class="surface-muted">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="tiny-label">{{ $product->category }}</p>
                            <h3 class="mt-2 text-2xl font-semibold text-[var(--text)]">{{ $product->name }}</h3>
                            <p class="mt-3 text-sm leading-6 text-stone-600">{{ $product->description }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-semibold text-[var(--accent-dark)]">{{ $product->price_display }}</p>
                            <p class="mt-2 text-xs text-stone-500">{{ $product->prep_time_minutes }} mins</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="status-pill {{ $product->is_available ? 'bg-emerald-100 text-emerald-900' : 'bg-stone-100 text-stone-700' }}">
                            {{ $product->is_available ? 'Available' : 'Hidden from menu' }}
                        </span>
                        @if ($product->is_featured)
                            <span class="status-pill bg-amber-100 text-amber-900">Featured</span>
                        @endif
                        <span class="status-pill bg-stone-100 text-stone-700">{{ $product->ingredients->count() }} ingredients</span>
                    </div>

                    <div class="mt-5 helper-card">
                        <p class="tiny-label">Recipe summary</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($product->ingredients as $ingredient)
                                <span class="rounded-full border border-[var(--line)] bg-white px-3 py-2 text-xs font-semibold text-stone-600">
                                    {{ $ingredient->name }}: {{ number_format($ingredient->pivot->quantity_required, 2) }} {{ $ingredient->unit }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap justify-end gap-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-secondary">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this menu item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
