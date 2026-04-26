@csrf
<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Name *</label>
        <input type="text" name="name" required value="{{ old('name', $product->name ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Brand</label>
        <input type="text" name="brand" value="{{ old('brand', $product->brand ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Category *</label>
        <select name="category_id" required class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Image</label>
        <input type="file" name="image" accept="image/*" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
        @if (!empty($product->image))
            <img src="{{ $product->imageUrl() }}" class="mt-2 h-16 w-16 rounded-lg object-cover" alt="">
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="text-xs font-semibold uppercase text-slate-500">Short description</label>
        <textarea name="short_description" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('short_description', $product->short_description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="text-xs font-semibold uppercase text-slate-500">Description</label>
        <textarea name="description" rows="5" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Price *</label>
        <input type="number" step="0.01" name="price" required value="{{ old('price', $product->price ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Compare price</label>
        <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price', $product->compare_price ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Stock *</label>
        <input type="number" name="stock" required value="{{ old('stock', $product->stock ?? 0) }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Dosage</label>
        <input type="text" name="dosage" value="{{ old('dosage', $product->dosage ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Weight</label>
        <input type="text" name="weight" value="{{ old('weight', $product->weight ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    </div>
    <div class="flex flex-wrap items-center gap-6 md:col-span-2">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"> Active</label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="requires_prescription" value="1" @checked(old('requires_prescription', $product->requires_prescription ?? false)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"> Requires prescription</label>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Save product</button>
    <a href="{{ route('chemist.products.index') }}" class="rounded-lg border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
</div>
