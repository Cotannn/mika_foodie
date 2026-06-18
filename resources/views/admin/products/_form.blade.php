@php
    $recipeValues = old('ingredients', $product->exists ? $product->ingredients->pluck('pivot.quantity_required', 'id')->map(fn ($value) => (float) $value)->all() : []);
@endphp

<div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
    <div class="space-y-5">
        <div class="helper-card">
            <p class="tiny-label">Before you save</p>
            <p class="mt-2 text-sm text-stone-700">Fill in the basic product details first, then add ingredient quantities on the right.</p>
        </div>

        <div>
            <label for="name" class="field-label">Product name</label>
            <input id="name" name="name" type="text" class="field-input" value="{{ old('name', $product->name) }}" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="category" class="field-label">Category</label>
                <input id="category" name="category" type="text" class="field-input" value="{{ old('category', $product->category) }}" required />
                <x-input-error :messages="$errors->get('category')" class="mt-2" />
            </div>

            <div>
                <label for="price" class="field-label">Price (RM)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" class="field-input" value="{{ old('price', $product->price) }}" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>
        </div>

        <div>
            <label for="prep_time_minutes" class="field-label">Preparation time (minutes)</label>
            <input id="prep_time_minutes" name="prep_time_minutes" type="number" min="1" class="field-input" value="{{ old('prep_time_minutes', $product->prep_time_minutes ?: 30) }}" required />
            <x-input-error :messages="$errors->get('prep_time_minutes')" class="mt-2" />
        </div>

        <div>
            <label for="description" class="field-label">Description</label>
            <textarea id="description" name="description" class="field-textarea">{{ old('description', $product->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <label class="flex items-center gap-3 rounded-3xl border border-stone-200 bg-stone-50/80 px-4 py-4 text-sm font-semibold text-stone-700">
                <input type="checkbox" name="is_available" value="1" class="rounded border-stone-300 text-[var(--cocoa)] focus:ring-[var(--cocoa)]" @checked(old('is_available', $product->is_available ?? true))>
                Available for ordering
            </label>

            <label class="flex items-center gap-3 rounded-3xl border border-stone-200 bg-stone-50/80 px-4 py-4 text-sm font-semibold text-stone-700">
                <input type="checkbox" name="is_featured" value="1" class="rounded border-stone-300 text-[var(--cocoa)] focus:ring-[var(--cocoa)]" @checked(old('is_featured', $product->is_featured ?? false))>
                Show as featured
            </label>
        </div>
    </div>

    <div>
        <p class="tiny-label">Recipe setup</p>
        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Ingredients used for this item</h2>
        <p class="mt-3 text-sm leading-6 text-stone-600">
            Enter how much of each ingredient is needed. Leave the value at `0` when an ingredient is not used in this recipe.
        </p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            @foreach ($ingredients as $ingredient)
                <div class="surface-muted">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-[var(--text)]">{{ $ingredient->name }}</h3>
                            <p class="mt-1 text-xs uppercase tracking-[0.18em] text-stone-500">{{ $ingredient->unit }}</p>
                        </div>
                        <span class="text-xs font-semibold text-stone-500">Stock {{ number_format($ingredient->stock_quantity, 2) }}</span>
                    </div>
                    <div class="mt-4">
                        <label for="ingredient-{{ $ingredient->id }}" class="field-label">Quantity used</label>
                        <input
                            id="ingredient-{{ $ingredient->id }}"
                            name="ingredients[{{ $ingredient->id }}]"
                            type="number"
                            step="0.01"
                            min="0"
                            class="field-input"
                            value="{{ old('ingredients.'.$ingredient->id, $recipeValues[$ingredient->id] ?? 0) }}"
                        />
                        <x-input-error :messages="$errors->get('ingredients.'.$ingredient->id)" class="mt-2" />
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-8 flex flex-wrap justify-end gap-3">
    <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancel</a>
    <button type="submit" class="btn-primary">{{ $product->exists ? 'Update menu item' : 'Create menu item' }}</button>
</div>
