<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div>
            <img src="{{ asset('assets/logos/pharmapaws.svg') }}" alt="PharmaPaws" class="h-10">
            <p class="mt-3 text-sm text-slate-600">Your trusted online pharmacy and pet care store — delivering medicine and premium pet food to your door.</p>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-slate-900">Shop</h4>
            <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                <li><a href="{{ route('products.index', ['type' => 'medicine']) }}" class="hover:text-emerald-600">Medicine</a></li>
                <li><a href="{{ route('products.index', ['type' => 'pet_food']) }}" class="hover:text-emerald-600">Pet Food</a></li>
                <li><a href="{{ route('products.index', ['sort' => 'price_asc']) }}" class="hover:text-emerald-600">Best Prices</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-slate-900">Help</h4>
            <ul class="mt-3 space-y-1.5 text-sm text-slate-600">
                <li><a href="#" class="hover:text-emerald-600">Shipping &amp; Returns</a></li>
                <li><a href="#" class="hover:text-emerald-600">Privacy Policy</a></li>
                <li><a href="#" class="hover:text-emerald-600">Contact Us</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-slate-900">Stay in the loop</h4>
            <p class="mt-3 text-sm text-slate-600">Get offers and wellness tips straight to your inbox.</p>
            <form class="mt-3 flex gap-2">
                <input type="email" placeholder="you@email.com" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                <button class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Subscribe</button>
            </form>
        </div>
    </div>
    <div class="border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} PharmaPaws. All rights reserved.
    </div>
</footer>
