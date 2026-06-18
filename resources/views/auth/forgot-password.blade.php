<x-guest-layout>
    <div class="space-y-2">
        <span class="tiny-label">Password help</span>
        <h1 class="text-3xl font-semibold text-[var(--text)]">Reset your password</h1>
        <p class="text-sm leading-6 text-stone-600">
            Enter your email address and we will send you a reset link so you can choose a new password.
        </p>
    </div>

    <x-auth-session-status class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mt-8">
            <x-input-label for="email" :value="__('Email address')" />
            <x-text-input id="email" class="mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-8 flex justify-end">
            <x-primary-button>
                {{ __('Send reset link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
