<x-guest-layout>
    <div class="space-y-2">
        <span class="tiny-label">Verify email</span>
        <h1 class="text-3xl font-semibold text-[var(--text)]">Check your inbox</h1>
        <p class="text-sm leading-6 text-stone-600">
            Before you continue, verify your email address using the link we just sent you. If you did not receive it, you can request another one below.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                {{ __('Resend verification email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="text-sm font-semibold text-stone-500 transition hover:text-[var(--accent-dark)]">
                {{ __('Log out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
