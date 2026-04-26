@extends('layouts.admin')

@section('heading', 'Products')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ New Product</a>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search products..." class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
    <select name="category" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
        <option value="">All categories</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? null) === $cat->slug)>{{ $cat->name }} ({{ $cat->type }})</option>
        @endforeach
    </select>
    <select name="type" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
        <option value="">All types</option>
        <option value="medicine" @selected(($filters['type'] ?? null) === 'medicine')">🏥 Medicine</option>
        <option value="pet_food" @selected(($filters['type'] ?? null) === 'pet_food')">🐕 Pet Food</option>
    </select>
    <select name="sort" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
        <option value="">Sort by</option>
        <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')">Name A-Z</option>
        <option value="name_desc" @selected(($filters['sort'] ?? null) === 'name_desc')">Name Z-A</option>
        <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')">Price Low-High</option>
        <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')">Price High-Low</option>
        <option value="stock_asc" @selected(($filters['sort'] ?? null) === 'stock_asc')">Stock Low-High</option>
        <option value="created_desc" @selected(($filters['sort'] ?? null) === 'created_desc')">Newest First</option>
    </select>
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Filter</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table class="w-full text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Product</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Price</th>
                <th class="px-4 py-3">Stock</th>
                <th class="px-4 py-3">Prescription</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($products as $product)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->imageUrl() }}" class="h-10 w-10 rounded-lg object-cover" alt="">
                            <div>
                                <div class="font-semibold">{{ $product->name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->sku }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $product->category->type === 'medicine' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $product->category->type === 'medicine' ? '🏥 Medicine' : '🐕 Pet Food' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-semibold">${{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="{{ $product->stock < 10 ? 'text-rose-600' : 'text-slate-700' }}">{{ $product->stock }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @if($product->requires_prescription)
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">⚠️ Required</span>
                        @else
                            <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-700">✓ No</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="ml-2 inline" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="text-sm font-semibold text-rose-600 hover:text-rose-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
