<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mika Foodie Bakery') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|work-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="page-shell flex min-h-screen items-center py-10">
            <div class="grid w-full gap-6 lg:grid-cols-[0.95fr_1.05fr]">
                <div class="glass-card hidden lg:block">
                    <div class="flex h-full flex-col justify-between gap-10">
                        <div class="space-y-5">
                            <x-application-logo class="text-current" />
                            <span class="status-pill bg-[var(--accent-soft)] text-[var(--accent-dark)]">Simple bakery workflow</span>
                            <div class="space-y-4">
                                <h1 class="text-5xl font-semibold leading-tight text-[var(--text)]">
                                    A beginner-friendly place to order, track, and manage bakery work.
                                </h1>
                                <p class="page-copy max-w-lg">
                                    Customers can browse the menu and place pickup orders. Admins can update order status, manage products, and keep stock levels accurate.
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="simple-stat">
                                <p class="tiny-label">Step 1</p>
                                <p class="mt-2 text-lg font-semibold text-[var(--accent-dark)]">Browse the menu</p>
                            </div>
                            <div class="simple-stat">
                                <p class="tiny-label">Step 2</p>
                                <p class="mt-2 text-lg font-semibold text-[var(--accent-dark)]">Place an order</p>
                            </div>
                            <div class="simple-stat">
                                <p class="tiny-label">Step 3</p>
                                <p class="mt-2 text-lg font-semibold text-[var(--accent-dark)]">Track updates</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-card w-full">
                    <div class="mb-8 flex items-center justify-between gap-4">
                        <a href="/" class="transition hover:opacity-80">
                            <x-application-logo class="text-current" />
                        </a>
                        <a href="{{ route('home') }}" class="text-sm font-semibold text-stone-500 transition hover:text-[var(--accent-dark)]">
                            Back to home
                        </a>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
