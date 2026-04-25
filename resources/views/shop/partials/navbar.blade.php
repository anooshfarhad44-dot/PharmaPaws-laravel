<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('assets/logos/pharmapaws-mark.svg') }}" alt="PharmaPaws" class="h-9 w-9">
            <span class="hidden text-lg font-bold text-slate-900 sm:inline">
                Pharma<span class="text-emerald-600">Paws</span>
            </span>
        </a>

        <form action="{{ route('products.index') }}" method="GET" class="flex-1 max-w-xl">
            <div class="relative">
                <input type="search" name="search" value="{{ request('search') }}"
                       placeholder="Search medicine, pet food, brands..."
                       class="w-full rounded-full border border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm focus:border-emerald-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-100">
                <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            </div>
        </form>

        <nav class="flex items-center gap-3 text-sm">
            <a href="{{ route('products.index', ['type' => 'medicine']) }}" class="hidden text-slate-700 hover:text-emerald-600 md:inline">Medicine</a>
            <a href="{{ route('products.index', ['type' => 'pet_food']) }}" class="hidden text-slate-700 hover:text-emerald-600 md:inline">Pet Food</a>

            @auth
                <a href="{{ route('wishlist.index') }}" class="rounded-full p-2 text-slate-700 hover:bg-rose-50 hover:text-rose-600" title="Wishlist">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="relative rounded-full p-2 text-slate-700 hover:bg-emerald-50 hover:text-emerald-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </a>

            @auth
                <div class="relative" x-data="{ open: false }">
                    <button type="button" class="rounded-full bg-emerald-50 p-2 text-emerald-700 hover:bg-emerald-100" onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    </button>
                    <div class="absolute right-0 mt-2 hidden w-52 rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                        <div class="px-4 py-2 text-xs text-slate-500">{{ auth()->user()->email }}</div>
                        <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">My Orders</a>
                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Wishlist</a>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Profile</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-emerald-700 hover:bg-emerald-50">Admin Dashboard</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full px-4 py-2 text-left text-rose-600 hover:bg-rose-50">Sign out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="rounded-full px-3 py-1.5 text-sm font-medium text-slate-700 hover:text-emerald-600">Sign in</a>
                <a href="{{ route('register') }}" class="hidden rounded-full bg-emerald-600 px-4 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 sm:inline">Sign up</a>
            @endauth
        </nav>
    </div>
</header>
