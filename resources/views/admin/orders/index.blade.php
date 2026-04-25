@extends('layouts.admin')
@section('heading', 'Orders')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Orders</h1>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Order #, email, name..." class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
    <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
        <option value="">All statuses</option>
        @foreach ($statuses as $s)
            <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Filter</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Order #</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Items</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Payment</th>
                <th class="px-4 py-3">Placed</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $order)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3"><a href="{{ route('admin.orders.show', $order->order_number) }}" class="font-semibold text-emerald-600">{{ $order->order_number }}</a></td>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $order->customer_name }}</div>
                        <div class="text-xs text-slate-500">{{ $order->customer_email }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $order->items->count() }}</td>
                    <td class="px-4 py-3 font-semibold">${{ number_format($order->total, 2) }}</td>
                    <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold">{{ ucfirst($order->status) }}</span></td>
                    <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold">{{ ucfirst($order->payment_status) }}</span></td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $order->created_at->format('M j, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
