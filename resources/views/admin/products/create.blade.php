<x-app-layout>
    <x-slot name="header">
        <div class="space-y-3">
            <p class="tiny-label">New product</p>
            <h1 class="page-title">Add a menu item</h1>
            <p class="page-copy max-w-2xl">Create a new product, set its price and prep time, then connect the ingredients it uses.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('admin.products.store') }}" class="section-card">
        @csrf
        @include('admin.products._form')
    </form>
</x-app-layout>
