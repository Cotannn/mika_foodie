<x-guest-layout>
    <div class="space-y-2">
        <span class="tiny-label">Welcome back</span>
        <h1 class="text-3xl font-semibold text-[var(--text)]">Sign in to continue</h1>
        <p class="text-sm leading-6 text-stone-600">
            Customers can place and track pickup orders here. Admins can manage orders, stock, menu items, and reports.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="helper-card mt-6 text-sm text-stone-600">
        <p class="font-semibold text-[var(--cocoa)]">Demo accounts</p>
        <p class="mt-2">Admin: <span class="font-semibold">admin@mikafoodie.test</span></p>
        <p>Customer: <span class="font-semibold">customer@mikafoodie.test</span></p>
        <p>Password: <span class="font-semibold">password</span></p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mt-8 space-y-5">
            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" class="field-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" class="field-input" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
        </div>

        <div class="mt-5 flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-stone-600">
                <input id="remember_me" type="checkbox" class="rounded border-stone-300 text-[var(--cocoa)] focus:ring-[var(--cocoa)]" name="remember">
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-stone-500 transition hover:text-[var(--cocoa)]" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif
        </div>

        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-semibold text-stone-500 transition hover:text-[var(--cocoa)]" href="{{ route('register') }}">
                Need an account?
            </a>

            <button type="submit" class="btn-primary">
                Log in
            </button>
        </div>
    </form>
</x-guest-layout>
