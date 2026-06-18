<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Mika Foodie Bakery') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|work-sans:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="page-shell py-6">
            <div class="glass-card flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <x-application-logo />

                <div class="page-actions">
                    <a href="{{ route('menu.index') }}" class="btn-secondary">Browse menu</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary">Open my dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">Log in</a>
                        <a href="{{ route('register') }}" class="btn-primary">Create account</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="page-shell pb-12">
            <section class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
                <div class="glass-card">
                    <span class="status-pill bg-[var(--accent-soft)] text-[var(--accent-dark)]">Simple bakery ordering</span>
                    <h1 class="mt-5 max-w-3xl text-5xl font-semibold leading-tight text-[var(--text)] sm:text-6xl">
                        A simpler bakery system for customers and first-time admins.
                    </h1>
                    <p class="mt-5 max-w-2xl page-copy">
                        Mika Foodie Bakery lets customers place pickup orders in a few steps while giving admins a clearer way to manage menu items, order status, stock levels, and sales.
                    </p>

                    <div class="mt-8 page-actions">
                        <a href="{{ route('menu.index') }}" class="btn-primary">Start with the menu</a>
                        @auth
                            <a href="{{ route('orders.create') }}" class="btn-secondary">Place an order</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-secondary">Create customer account</a>
                        @endauth
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-3">
                        <div class="simple-stat">
                            <p class="tiny-label">Available items</p>
                            <p class="stat-value">{{ $stats['menu_items'] }}</p>
                            <p class="mt-2 text-sm text-stone-600">Products ready to order today.</p>
                        </div>
                        <div class="simple-stat">
                            <p class="tiny-label">Completed orders</p>
                            <p class="stat-value">{{ $stats['completed_orders'] }}</p>
                            <p class="mt-2 text-sm text-stone-600">Orders tracked through the full workflow.</p>
                        </div>
                        <div class="simple-stat">
                            <p class="tiny-label">Customer accounts</p>
                            <p class="stat-value">{{ $stats['customers'] }}</p>
                            <p class="mt-2 text-sm text-stone-600">Users already using the system.</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4">
                    <section class="section-card">
                        <p class="tiny-label">How it works</p>
                        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Start in 3 easy steps</h2>
                        <div class="mt-6 grid gap-3">
                            <div class="step-card">
                                <p class="tiny-label">Step 1</p>
                                <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Browse the menu</h3>
                                <p class="mt-2 text-sm leading-6 text-stone-600">Review bakery items, prices, and estimated prep time before you order.</p>
                            </div>
                            <div class="step-card">
                                <p class="tiny-label">Step 2</p>
                                <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Choose a pickup time</h3>
                                <p class="mt-2 text-sm leading-6 text-stone-600">Select the products you want and submit your pickup request.</p>
                            </div>
                            <div class="step-card">
                                <p class="tiny-label">Step 3</p>
                                <h3 class="mt-2 text-xl font-semibold text-[var(--accent-dark)]">Track the order</h3>
                                <p class="mt-2 text-sm leading-6 text-stone-600">Check when the bakery confirms, prepares, and marks your order as ready.</p>
                            </div>
                        </div>
                    </section>

                    <section class="section-card">
                        <p class="tiny-label">Admin use</p>
                        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">For staff and project demos</h2>
                        <p class="mt-3 page-copy">
                            Admins can update order status, edit products, manage ingredient stock, and review sales without digging through crowded screens.
                        </p>
                    </section>
                </div>
            </section>

            <section class="mt-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="tiny-label">Featured menu</p>
                        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Popular bakery picks</h2>
                    </div>
                    <a href="{{ route('menu.index') }}" class="text-sm font-semibold text-[var(--accent-dark)] transition hover:opacity-80">
                        View full menu
                    </a>
                </div>

                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($featuredProducts as $product)
                        <article class="section-card">
                            <p class="tiny-label">{{ $product->category }}</p>
                            <h3 class="mt-3 text-2xl font-semibold text-[var(--text)]">{{ $product->name }}</h3>
                            <p class="mt-3 text-sm leading-6 text-stone-600">{{ $product->description }}</p>
                            <div class="mt-5 flex items-center justify-between">
                                <span class="text-xl font-semibold text-[var(--accent-dark)]">{{ $product->price_display }}</span>
                                <span class="status-pill bg-stone-100 text-stone-700">{{ $product->prep_time_minutes }} mins</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>
    </body>
</html>
