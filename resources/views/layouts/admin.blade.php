<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — PharmaPaws')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logos/pharmapaws-mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-100 text-slate-900 antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-shrink-0 border-r border-slate-200 bg-white md:block">
            <div class="flex h-16 items-center gap-2 border-b border-slate-200 px-6">
                <img src="{{ asset('assets/logos/pharmapaws-mark.svg') }}" alt="" class="h-8 w-8">
                <div>
                    <div class="text-sm font-bold text-slate-900">PharmaPaws</div>
                    <div class="text-xs text-emerald-600">Admin</div>
                </div>
            </div>
            <nav class="p-4 text-sm">
                <!-- Main Navigation -->
                <div class="mb-4">
                    <h3 class="mb-2 text-xs font-semibold uppercase text-slate-400">Main</h3>
                    @php
                        $mainNav = [
                            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12h18M3 6h18M3 18h18'],
                        ];
                    @endphp
                    @foreach ($mainNav as $item)
                        <a href="{{ route($item['route']) }}"
                           class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs($item['route']) ? 'bg-emerald-50 font-semibold text-emerald-700' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $item['icon'] }}"/></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <!-- Catalog Management -->
                <div class="mb-4">
                    <h3 class="mb-2 text-xs font-semibold uppercase text-slate-400">Catalog</h3>
                    @php
                        $catalogNav = [
                            ['route' => 'admin.products.index', 'label' => 'Products', 'icon' => 'M21 16V8l-9-5-9 5v8l9 5 9-5z'],
                            ['route' => 'admin.categories.index', 'label' => 'Categories', 'icon' => 'M4 6h16M4 12h10M4 18h16'],
                        ];
                    @endphp
                    @foreach ($catalogNav as $item)
                        <a href="{{ route($item['route']) }}"
                           class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'bg-emerald-50 font-semibold text-emerald-700' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $item['icon'] }}"/></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <!-- Sales Management -->
                <div class="mb-4">
                    <h3 class="mb-2 text-xs font-semibold uppercase text-slate-400">Sales</h3>
                    @php
                        $salesNav = [
                            ['route' => 'admin.orders.index', 'label' => 'Orders', 'icon' => 'M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z'],
                        ];
                    @endphp
                    @foreach ($salesNav as $item)
                        <a href="{{ route($item['route']) }}"
                           class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'bg-emerald-50 font-semibold text-emerald-700' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $item['icon'] }}"/></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <!-- System Management -->
                <div class="mb-4">
                    <h3 class="mb-2 text-xs font-semibold uppercase text-slate-400">System</h3>
                    @php
                        $systemNav = [
                            ['route' => 'admin.users.index', 'label' => 'Users', 'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2 M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M23 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75'],
                        ];
                    @endphp
                    @foreach ($systemNav as $item)
                        <a href="{{ route($item['route']) }}"
                           class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'bg-emerald-50 font-semibold text-emerald-700' : 'text-slate-700 hover:bg-slate-100' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $item['icon'] }}"/></svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <!-- Quick Stats -->
                <div class="mb-4">
                    <h3 class="mb-2 text-xs font-semibold uppercase text-slate-400">Quick Stats</h3>
                    <div class="space-y-2 rounded-lg bg-slate-50 p-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-600">Total Products</span>
                            <span class="font-semibold text-slate-900">{{ \App\Models\Product::count() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-600">Active Orders</span>
                            <span class="font-semibold text-slate-900">{{ \App\Models\Order::whereNotIn('status', ['delivered', 'cancelled'])->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-600">Customers</span>
                            <span class="font-semibold text-slate-900">{{ \App\Models\User::where('role', 'customer')->count() }}</span>
                        </div>
                    </div>
                </div>

                <div class="my-4 border-t border-slate-200"></div>
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 17l-5-5 5-5"/></svg>
                    Back to site
                </a>
            </nav>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                <div class="text-sm font-semibold text-slate-500">@yield('heading', 'Admin')</div>
                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-500 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Sign out</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
