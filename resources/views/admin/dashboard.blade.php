@extends('layouts.admin')

@section('heading', 'Dashboard')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @php
        $cards = [
            ['label' => 'Total Orders',   'value' => $stats['orders'],         'color' => 'emerald'],
            ['label' => 'Revenue',        'value' => '$' . number_format($stats['revenue'], 2), 'color' => 'blue'],
            ['label' => 'Active Products','value' => $stats['active_products'],'color' => 'orange'],
            ['label' => 'Customers',      'value' => $stats['customers'],      'color' => 'slate'],
        ];
    @endphp
    @foreach ($cards as $c)
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="text-xs font-semibold uppercase text-slate-500">{{ $c['label'] }}</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $c['value'] }}</div>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-2">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">Latest orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-600">View all</a>
        </div>
        <table class="mt-4 w-full text-sm">
            <thead class="text-left text-xs uppercase text-slate-500">
                <tr><th class="py-2">Order #</th><th>Customer</th><th>Status</th><th class="text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($latestOrders as $order)
                    <tr>
                        <td class="py-2"><a href="{{ route('admin.orders.show', $order->order_number) }}" class="font-semibold text-emerald-600">{{ $order->order_number }}</a></td>
                        <td>{{ $order->customer_name }}</td>
                        <td><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">{{ ucfirst($order->status) }}</span></td>
                        <td class="text-right font-semibold">${{ number_format($order->total, 2) }}</td>
                    </tr>
                @endforeach
                @if ($latestOrders->isEmpty())
                    <tr><td colspan="4" class="py-6 text-center text-slate-400">No orders yet.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900">Top products</h2>
        <ul class="mt-4 space-y-3">
            @foreach ($topProducts as $p)
                <li class="flex items-center gap-3">
                    <img src="{{ $p->imageUrl() }}" class="h-10 w-10 rounded-lg object-cover" alt="">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-slate-900">{{ $p->name }}</div>
                        <div class="text-xs text-slate-500">{{ $p->reviews_count }} reviews · ⭐ {{ number_format($p->rating, 1) }}</div>
                    </div>
                    <div class="text-sm font-bold">${{ number_format($p->price, 2) }}</div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

@if ($stats['low_stock'] > 0)
    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
        <strong>{{ $stats['low_stock'] }} products</strong> are low on stock (&lt; 10 units).
        <a href="{{ route('admin.products.index', ['sort' => 'price_asc']) }}" class="ml-2 underline">Review inventory →</a>
    </div>
@endif
@endsection
