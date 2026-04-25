@props(['product'])

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-gradient-to-br from-emerald-50 to-blue-50">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
             class="h-full w-full object-cover transition group-hover:scale-105" loading="lazy">
        @if ($product->isOnSale())
            <span class="absolute left-3 top-3 rounded-full bg-rose-500 px-2.5 py-0.5 text-xs font-semibold text-white">-{{ $product->discountPercent() }}%</span>
        @endif
        @if ($product->stock <= 0)
            <span class="absolute right-3 top-3 rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-semibold text-white">Out of stock</span>
        @elseif ($product->requires_prescription)
            <span class="absolute right-3 top-3 rounded-full bg-blue-600 px-2.5 py-0.5 text-xs font-semibold text-white">Rx</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs uppercase tracking-wider text-slate-400">{{ $product->category->name ?? '' }}</p>
        <h3 class="mt-1 line-clamp-2 text-sm font-semibold text-slate-900">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-emerald-600">{{ $product->name }}</a>
        </h3>
        @if ($product->brand)
            <p class="text-xs text-slate-500">{{ $product->brand }}</p>
        @endif

        <div class="mt-2 flex items-center gap-1 text-xs text-amber-500">
            @for ($i = 1; $i <= 5; $i++)
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="{{ $i <= round($product->rating) ? 'currentColor' : '#e2e8f0' }}"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.9-5.2-2.8-5.2 2.8 1-5.9L1.5 7.7l5.9-.9z"/></svg>
            @endfor
            <span class="ml-1 text-slate-500">({{ $product->reviews_count }})</span>
        </div>

        <div class="mt-auto flex items-end justify-between pt-3">
            <div>
                <div class="text-lg font-bold text-slate-900">${{ number_format($product->price, 2) }}</div>
                @if ($product->isOnSale())
                    <div class="text-xs text-slate-400 line-through">${{ number_format($product->compare_price, 2) }}</div>
                @endif
            </div>
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button type="submit" @disabled($product->stock <= 0)
                        class="rounded-full bg-emerald-600 p-2 text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                </button>
            </form>
        </div>
    </div>
</article>
