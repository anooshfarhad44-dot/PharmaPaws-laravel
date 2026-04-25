<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PharmaPaws') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logos/pharmapaws-mark.svg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-screen overflow-hidden bg-slate-50">
            {{-- Decorative background --}}
            <div class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-emerald-200/40 blur-3xl"></div>
                <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-blue-200/40 blur-3xl"></div>
                <div class="absolute left-1/2 top-1/3 h-72 w-72 -translate-x-1/2 rounded-full bg-orange-200/30 blur-3xl"></div>
            </div>

            {{-- Brand / marketing panel (hidden on small screens) --}}
            <aside class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-500 to-blue-600 p-12 text-white lg:flex">
                <div class="pointer-events-none absolute inset-0 opacity-30">
                    <svg class="h-full w-full" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="80" cy="80" r="6" fill="#fff"/>
                        <circle cx="320" cy="120" r="4" fill="#fff"/>
                        <circle cx="260" cy="300" r="8" fill="#fff"/>
                        <circle cx="120" cy="340" r="5" fill="#fff"/>
                    </svg>
                </div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <img src="{{ asset('assets/logos/pharmapaws-mark.svg') }}" alt="PharmaPaws" class="h-12 w-12 drop-shadow-lg">
                    <div>
                        <div class="text-xl font-bold leading-tight">PharmaPaws</div>
                        <div class="text-xs uppercase tracking-[0.2em] text-emerald-100">Medicine &amp; Pet Care</div>
                    </div>
                </a>

                <div class="relative">
                    <h2 class="text-4xl font-bold leading-tight">
                        Care for your family —<br>
                        <span class="text-orange-200">human and furry.</span>
                    </h2>
                    <p class="mt-4 max-w-md text-emerald-50">
                        Prescription medicine, vitamins, and premium pet nutrition delivered fast. One checkout. Licensed pharmacists. Happy tails.
                    </p>
                    <ul class="mt-6 space-y-2 text-sm text-emerald-50">
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg>
                            Free shipping on orders over $50
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg>
                            Licensed pharmacy, verified Rx
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-orange-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg>
                            Vet-approved pet nutrition
                        </li>
                    </ul>
                </div>

                <div class="relative text-xs text-emerald-100">
                    &copy; {{ date('Y') }} PharmaPaws. All rights reserved.
                </div>
            </aside>

            {{-- Form panel --}}
            <main class="flex w-full items-center justify-center px-4 py-10 sm:px-8 lg:w-1/2">
                <div class="w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 lg:hidden">
                        <img src="{{ asset('assets/logos/pharmapaws-mark.svg') }}" alt="PharmaPaws" class="h-10 w-10">
                        <span class="text-lg font-bold text-slate-900">
                            Pharma<span class="text-emerald-600">Paws</span>
                        </span>
                    </a>

                    <div class="rounded-3xl border border-slate-200/70 bg-white/90 p-8 shadow-xl shadow-emerald-100/40 backdrop-blur">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-500">
                        <a href="{{ route('home') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">← Back to store</a>
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
