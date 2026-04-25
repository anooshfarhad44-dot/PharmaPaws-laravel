@extends('layouts.admin')
@section('heading', 'Categories')
@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ New Category</a>
</div>
<div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr><th class="px-4 py-3">Name</th><th>Type</th><th>Status</th><th class="text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($categories as $cat)
                <tr>
                    <td class="px-4 py-3 font-semibold">{{ $cat->name }}</td>
                    <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $cat->type) }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $cat->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $cat->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-sm font-semibold text-emerald-600">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="ml-2 inline" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button class="text-sm font-semibold text-rose-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
