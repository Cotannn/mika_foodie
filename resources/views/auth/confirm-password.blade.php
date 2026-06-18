<x-guest-layout>
    <div class="space-y-2">
        <span class="tiny-label">Security check</span>
        <h1 class="text-3xl font-semibold text-[var(--text)]">Confirm your password</h1>
        <p class="text-sm leading-6 text-stone-600">
            This is a protected action. Enter your password to continue.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mt-8">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-8 flex justify-end">
            <x-primary-button>
                {{ __('Confirm password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
