@csrf
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Name *</label>
        <input type="text" name="name" required value="{{ old('name', $category->name ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Type *</label>
        <select name="type" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="medicine" @selected(old('type', $category->type ?? '') === 'medicine')>Medicine</option>
            <option value="pet_food" @selected(old('type', $category->type ?? '') === 'pet_food')>Pet Food</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="text-xs font-semibold uppercase text-slate-500">Description</label>
        <textarea name="description" rows="3" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ old('description', $category->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="text-xs font-semibold uppercase text-slate-500">Image</label>
        <input type="file" name="image" accept="image/*" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm md:col-span-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="rounded border-slate-300 text-emerald-600"> Active
    </label>
</div>
<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Save category</button>
    <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">Cancel</a>
</div>
