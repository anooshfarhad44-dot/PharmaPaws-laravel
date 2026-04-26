@extends('layouts.chemist')

@section('heading', 'Orders')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Orders</h1>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Order #, email, name..." class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
    <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        <option value="">All statuses</option>
        @foreach ($statuses as $s)
            <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition-colors">Filter</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-4">Order #</th>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">My Items</th>
                <th class="px-6 py-4">Total Value</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Placed At</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $order)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="font-semibold text-slate-900">{{ $order->order_number }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                        <div class="text-xs text-slate-500">{{ $order->customer_email }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $myItems = $order->items->filter(fn($item) => $item->product->user_id === auth()->id());
                        @endphp
                        <span class="font-medium text-slate-700">{{ $myItems->count() }} items</span>
                    </td>
                    <td class="px-6 py-4 font-semibold text-slate-900">
                        ${{ number_format($myItems->sum('total'), 2) }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-slate-100 text-slate-700">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-500">
                        {{ $order->created_at->format('M j, Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('chemist.orders.show', $order->order_number) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">View Details</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                        No orders found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
