@extends('layouts.admin')

@section('heading', 'Products')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ New Product</a>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search..." class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
    <select name="category" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
        <option value="">All categories</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? null) === $cat->slug)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Filter</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table class="w-full text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Product</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Price</th>
                <th class="px-4 py-3">Stock</th>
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
                    <td class="px-4 py-3 font-semibold">${{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="{{ $product->stock < 10 ? 'text-rose-600' : 'text-slate-700' }}">{{ $product->stock }}</span>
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
