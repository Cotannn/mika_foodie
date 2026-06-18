<section class="space-y-6">
    <header>
        <span class="tiny-label">Danger zone</span>
        <h2 class="mt-2 text-2xl font-semibold text-[var(--espresso)]">
            Delete account
        </h2>

        <p class="mt-2 text-sm leading-6 text-stone-600">
            Deleting your account removes your access to the system. For project demos, keep this only for intentional clean-up.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        type="button"
        class="btn-danger"
    >Delete account</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-semibold text-[var(--espresso)]">
                Are you sure you want to delete your account?
            </h2>

            <p class="mt-2 text-sm leading-6 text-stone-600">
                This action permanently removes your account. Enter your password to confirm.
            </p>

            <div class="mt-6">
                <label for="password" class="field-label">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="field-input"
                    placeholder="Password"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" class="btn-secondary" x-on:click="$dispatch('close')">
                    Cancel
                </button>

                <button type="submit" class="btn-danger ms-3">
                    Delete account
                </button>
            </div>
        </form>
    </x-modal>
</section>
