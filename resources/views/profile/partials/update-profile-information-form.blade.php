<section>
    <header>
        <span class="tiny-label">Customer profile</span>
        <h2 class="mt-2 text-2xl font-semibold text-[var(--espresso)]">
            Profile information
        </h2>

        <p class="mt-2 text-sm leading-6 text-stone-600">
            Update your customer details so your pickup orders and account records stay in sync.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="field-label">Full name</label>
            <input id="name" name="name" type="text" class="field-input" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" name="email" type="email" class="field-input" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div>
                <label for="phone" class="field-label">Phone number</label>
                <input id="phone" name="phone" type="text" class="field-input" value="{{ old('phone', $user->phone) }}" autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
        </div>

        <div>
            <label for="address" class="field-label">Address</label>
            <textarea id="address" name="address" class="field-textarea" autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="rounded-3xl border border-stone-200 bg-stone-50/90 px-4 py-4 text-sm text-stone-600">
            <p class="font-semibold text-stone-700">Customer role</p>
            <p class="mt-1">
                Your account is registered as
                <span class="font-semibold text-[var(--cocoa)]">{{ ucfirst($user->role) }}</span>.
            </p>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 space-y-2">
                    <p>Your email address is unverified.</p>
                    <button form="send-verification" class="btn-secondary" type="submit">
                        Re-send verification email
                    </button>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary">Save changes</button>

            @if (session('status') === 'profile-updated')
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
