@extends('layouts.chemist')

@section('heading', 'My Products')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">My Products</h1>
    <a href="{{ route('chemist.products.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">+ New Product</a>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <div class="relative">
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search my products..." class="w-64 rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <select name="category" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        <option value="">All categories</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? null) === $cat->slug)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="sort" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        <option value="">Sort by</option>
        <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')">Name A-Z</option>
        <option value="name_desc" @selected(($filters['sort'] ?? null) === 'name_desc')">Name Z-A</option>
        <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')">Price Low-High</option>
        <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')">Price High-Low</option>
        <option value="stock_asc" @selected(($filters['sort'] ?? null) === 'stock_asc')">Stock Low-High</option>
        <option value="created_desc" @selected(($filters['sort'] ?? null) === 'created_desc')">Newest First</option>
    </select>
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition-colors">Filter</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-4">Product</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Price</th>
                <th class="px-6 py-4">Stock</th>
                <th class="px-6 py-4">Prescription</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($products as $product)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->imageUrl() }}" class="h-10 w-10 rounded-lg object-cover bg-slate-100" alt="">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $product->name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->sku }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $product->category->type === 'medicine' ? 'bg-blue-50 text-blue-700' : 'bg-orange-50 text-orange-700' }}">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-semibold text-slate-900">${{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="{{ $product->stock < 10 ? 'text-rose-600 font-medium' : 'text-slate-700' }}">{{ $product->stock }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($product->requires_prescription)
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700">⚠️ Required</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">✓ No</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-50 text-slate-600' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <a href="{{ route('chemist.products.edit', $product) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 mr-3">Edit</a>
                        <form method="POST" action="{{ route('chemist.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="text-sm font-semibold text-rose-600 hover:text-rose-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                        No products found. <a href="{{ route('chemist.products.create') }}" class="text-emerald-600 font-semibold">Add your first product</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
