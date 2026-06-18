<x-guest-layout>
    <div class="space-y-2">
        <span class="tiny-label">Create customer account</span>
        <h1 class="text-3xl font-semibold text-[var(--text)]">Create your bakery account</h1>
        <p class="text-sm leading-6 text-stone-600">
            Register once to place pickup orders, track updates, and save your contact details for future orders.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mt-8 grid gap-5">
            <div>
                <label for="name" class="field-label">Full name</label>
                <input id="name" class="field-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" class="field-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="phone" class="field-label">Phone number</label>
                <input id="phone" class="field-input" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div>
                <label for="address" class="field-label">Address</label>
                <textarea id="address" class="field-textarea" name="address" autocomplete="street-address">{{ old('address') }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" class="field-input" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <input id="password_confirmation" class="field-input" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-semibold text-stone-500 transition hover:text-[var(--cocoa)]" href="{{ route('login') }}">
                Already registered?
            </a>

            <button type="submit" class="btn-primary">
                Create account
            </button>
        </div>
    </form>
</x-guest-layout>
