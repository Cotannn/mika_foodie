<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Menu | {{ config('app.name', 'Mika Foodie Bakery') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|work-sans:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="page-shell py-6">
            <div class="glass-card flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('home') }}" class="transition hover:opacity-80">
                    <x-application-logo />
                </a>

                <div class="page-actions">
                    <a href="{{ route('home') }}" class="btn-secondary">Back home</a>
                    @auth
                        <a href="{{ route('orders.create') }}" class="btn-primary">Order from this menu</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Log in to order</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="page-shell pb-12">
            <section class="glass-card">
                <p class="tiny-label">Menu guide</p>
                <div class="mt-4 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div>
                        <h1 class="page-title">Bakery menu made simple</h1>
                        <p class="mt-3 page-copy">
                            Browse products by category, compare prices, and check the estimated prep time before placing your pickup order.
                        </p>
                    </div>

                    <div class="grid gap-3">
                        <div class="helper-card">
                            <p class="tiny-label">Quick tip</p>
                            <p class="mt-2 text-sm text-stone-700">Prices are shown in Malaysian Ringgit (RM) and prep time is only an estimate.</p>
                        </div>
                        <div class="helper-card">
                            <p class="tiny-label">Available now</p>
                            <p class="mt-2 text-sm text-stone-700">{{ $categories->flatten()->count() }} products are currently open for ordering.</p>
                        </div>
                    </div>
                </div>
            </section>

            <div class="mt-8 space-y-8">
                @foreach ($categories as $category => $products)
                    <section class="section-card">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="tiny-label">Category</p>
                                <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">{{ $category }}</h2>
                            </div>
                            <span class="status-pill bg-stone-100 text-stone-700">{{ $products->count() }} items</span>
                        </div>

                        <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $product)
                                <article class="metric-card">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-2xl font-semibold text-[var(--text)]">{{ $product->name }}</h3>
                                            <p class="mt-3 text-sm leading-6 text-stone-600">{{ $product->description }}</p>
                                        </div>
                                        @if ($product->is_featured)
                                            <span class="status-pill bg-amber-100 text-amber-900">Popular</span>
                                        @endif
                                    </div>
                                    <div class="mt-6 flex items-center justify-between">
                                        <span class="text-xl font-semibold text-[var(--accent-dark)]">{{ $product->price_display }}</span>
                                        <span class="text-sm text-stone-500">About {{ $product->prep_time_minutes }} mins</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <section class="section-card mt-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="tiny-label">Ready to continue?</p>
                        <h2 class="mt-2 text-3xl font-semibold text-[var(--text)]">Move from browsing to ordering</h2>
                        <p class="mt-3 page-copy">When you are ready, choose your pickup time and submit the items you want.</p>
                    </div>
                    <div class="page-actions">
                        @auth
                            <a href="{{ route('orders.create') }}" class="btn-primary">Place an order</a>
                            <a href="{{ route('orders.index') }}" class="btn-secondary">View my orders</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary">Create account</a>
                            <a href="{{ route('login') }}" class="btn-secondary">Log in</a>
                        @endauth
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
