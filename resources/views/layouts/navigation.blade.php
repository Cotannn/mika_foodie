@php
    $user = Auth::user();
    $homeRoute = 'dashboard';

    if ($user->isAdmin()) {
        $links = [
            ['label' => 'Overview', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
            ['label' => 'Orders', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*')],
            ['label' => 'Products', 'route' => 'admin.products.index', 'active' => request()->routeIs('admin.products.*')],
            ['label' => 'Inventory', 'route' => 'admin.inventory.index', 'active' => request()->routeIs('admin.inventory.*')],
            ['label' => 'Reports', 'route' => 'admin.reports.index', 'active' => request()->routeIs('admin.reports.*')],
        ];

        $contextLabel = 'Admin workspace';
        $contextCopy = 'Use the tools below to manage orders, menu items, stock, and sales.';
    } else {
        $links = [
            ['label' => 'Home', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
            ['label' => 'New Order', 'route' => 'orders.create', 'active' => request()->routeIs('orders.create')],
            ['label' => 'My Orders', 'route' => 'orders.index', 'active' => request()->routeIs('orders.index') || request()->routeIs('orders.show')],
            ['label' => 'Menu', 'route' => 'menu.index', 'active' => request()->routeIs('menu.*')],
        ];

        $contextLabel = 'Customer area';
        $contextCopy = 'Place an order, check pickup status, and keep your profile up to date.';
    }
@endphp

<nav x-data="{ open: false }" class="border-b border-[var(--line)] bg-[var(--surface)]/95">
    <div class="page-shell py-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route($homeRoute) }}" class="transition hover:opacity-80">
                    <x-application-logo />
                </a>

                <div class="hidden lg:block">
                    <p class="text-sm font-semibold text-[var(--text)]">{{ $contextLabel }}</p>
                    <p class="text-xs text-stone-500">{{ $contextCopy }}</p>
                </div>
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <span class="status-pill {{ $user->isAdmin() ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' }}">
                    {{ $user->isAdmin() ? 'Admin' : 'Customer' }}
                </span>

                <x-dropdown align="right" width="64">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-2xl border border-[var(--line)] bg-white px-3 py-2 text-sm font-medium text-stone-700 shadow-sm transition hover:bg-[var(--surface-soft)]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[var(--accent-soft)] font-semibold text-[var(--accent-dark)]">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                            <span class="text-left">
                                <span class="block text-sm font-semibold text-stone-700">{{ $user->name }}</span>
                                <span class="block text-xs text-stone-500">{{ $user->email }}</span>
                            </span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile settings
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button
                @click="open = ! open"
                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-[var(--line)] bg-white text-stone-600 shadow-sm lg:hidden"
                type="button"
            >
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div class="mt-4 hidden flex-wrap gap-2 lg:flex">
            @foreach ($links as $link)
                <a
                    href="{{ route($link['route']) }}"
                    class="{{ $link['active'] ? 'bg-[var(--accent-dark)] text-white' : 'bg-white text-stone-600 hover:bg-[var(--surface-soft)]' }} rounded-xl border border-[var(--line)] px-4 py-2 text-sm font-semibold transition"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div x-show="open" x-transition class="border-t border-[var(--line)] bg-[var(--surface)] lg:hidden">
        <div class="page-shell space-y-3 py-4">
            <div class="helper-card">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[var(--accent-soft)] font-semibold text-[var(--accent-dark)]">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-stone-700">{{ $user->name }}</p>
                        <p class="text-xs text-stone-500">{{ $user->email }}</p>
                    </div>
                </div>
                <p class="mt-3 text-xs text-stone-500">{{ $contextCopy }}</p>
            </div>

            <div class="grid gap-2">
                @foreach ($links as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        class="{{ $link['active'] ? 'bg-[var(--accent-dark)] text-white' : 'bg-white text-stone-600' }} rounded-2xl border border-[var(--line)] px-4 py-3 text-sm font-semibold shadow-sm"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('profile.edit') }}" class="rounded-2xl border border-[var(--line)] bg-white px-4 py-3 text-sm font-semibold text-stone-600 shadow-sm">
                    Profile settings
                </a>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary w-full">
                    Log out
                </button>
            </form>
        </div>
    </div>
</nav>
