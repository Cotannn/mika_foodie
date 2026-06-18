<x-app-layout>
    <x-slot name="header">
        <div class="space-y-3">
            <p class="tiny-label">Edit product</p>
            <h1 class="page-title">Update {{ $product->name }}</h1>
            <p class="page-copy max-w-2xl">Change the details, availability, or recipe quantities for this menu item.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="section-card">
        @csrf
        @method('PUT')
        @include('admin.products._form')
    </form>
</x-app-layout>
