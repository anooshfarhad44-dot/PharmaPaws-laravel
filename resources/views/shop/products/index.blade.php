@extends('layouts.shop')

@section('title', 'Shop — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-900">Shop</h1>
    <p class="text-sm text-slate-500">{{ $products->total() }} products</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-[260px_1fr]">
        <aside>
            <form method="GET" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5">
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Search</label>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                           class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Category</label>
                    <select name="category" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                        <option value="">All categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? null) === $cat->slug)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Min $</label>
                        <input type="number" min="0" step="0.01" name="min_price" value="{{ $filters['min_price'] ?? '' }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Max $</label>
                        <input type="number" min="0" step="0.01" name="max_price" value="{{ $filters['max_price'] ?? '' }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Sort</label>
                    <select name="sort" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: Low → High</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: High → Low</option>
                        <option value="rating" @selected(($filters['sort'] ?? '') === 'rating')>Top Rated</option>
                        <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>Most Popular</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'] ?? false)
                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    In stock only
                </label>
                <div class="flex gap-2">
                    <button class="flex-1 rounded-lg bg-emerald-600 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Apply</button>
                    <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </aside>

        <div>
            @if ($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
                    No products match your filters.
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-8">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
