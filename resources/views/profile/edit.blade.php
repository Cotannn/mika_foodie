<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tiny-label">Customer Management</p>
                <h2 class="text-3xl font-semibold text-[var(--espresso)]">Profile settings</h2>
            </div>
            <p class="max-w-xl text-sm leading-6 text-stone-600">
                Keep your contact information updated so bakery pickup orders, invoices, and customer records stay accurate.
            </p>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <div class="section-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="space-y-6">
            <div class="section-card">
                @include('profile.partials.update-password-form')
            </div>

            <div class="section-card">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
