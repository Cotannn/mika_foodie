<section>
    <header>
        <span class="tiny-label">Security</span>
        <h2 class="mt-2 text-2xl font-semibold text-[var(--espresso)]">
            Update password
        </h2>

        <p class="mt-2 text-sm leading-6 text-stone-600">
            Keep your account protected with a strong password before sharing the system for demos or presentations.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="field-label">Current password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="field-input" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="field-label">New password</label>
            <input id="update_password_password" name="password" type="password" class="field-input" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="field-label">Confirm new password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="field-input" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary">Save password</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-emerald-700"
                >Saved.</p>
            @endif
        </div>
    </form>
</section>
