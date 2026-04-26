@extends('layouts.chemist')

@section('heading', 'Order ' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="{{ route('chemist.orders.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">← Back to Orders</a>
</div>

<div class="grid gap-6 lg:grid-cols-[1fr_320px]">
    <div class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">{{ $order->order_number }}</h1>
                    <p class="text-xs text-slate-500">Placed on {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($order->status) }}</span>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ ucfirst($order->payment_status) }}</span>
                </div>
            </div>

            <h3 class="mt-6 text-sm font-semibold text-slate-900">My Items in this Order</h3>
            <table class="mt-4 w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2">Product</th>
                        <th class="py-2">Price</th>
                        <th class="py-2">Qty</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $myItems = $order->items->filter(fn($item) => $item->product->user_id === auth()->id());
                    @endphp
                    @foreach ($myItems as $item)
                        <tr>
                            <td class="py-3">
                                <div class="font-medium text-slate-900">{{ $item->product_name }}</div>
                                <div class="text-xs text-slate-500">{{ $item->product_sku }}</div>
                            </td>
                            <td class="py-3 text-slate-600">${{ number_format($item->price, 2) }}</td>
                            <td class="py-3 text-slate-600">{{ $item->quantity }}</td>
                            <td class="py-3 text-right font-semibold text-slate-900">${{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 flex justify-end border-t border-slate-100 pt-4">
                <div class="text-right">
                    <div class="text-xs font-semibold uppercase text-slate-500">My Subtotal</div>
                    <div class="text-xl font-bold text-slate-900">${{ number_format($myItems->sum('total'), 2) }}</div>
                </div>
            </div>
        </div>

        @if($order->notes)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-semibold text-slate-900">Order Notes</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    <aside class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-xs font-semibold uppercase text-slate-500">Customer Details</h3>
            <div class="mt-3 text-sm">
                <div class="font-semibold text-slate-900">{{ $order->customer_name }}</div>
                <div class="text-slate-600 hover:text-emerald-600 transition-colors">
                    <a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a>
                </div>
                @if ($order->customer_phone)
                    <div class="text-slate-600">{{ $order->customer_phone }}</div>
                @endif
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-xs font-semibold uppercase text-slate-500">Shipping Address</h3>
            <div class="mt-3 text-sm text-slate-700 leading-relaxed">
                <div class="font-medium">{{ $order->customer_name }}</div>
                <div>{{ $order->shipping_address }}</div>
                <div>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</div>
                <div>{{ $order->shipping_country }}</div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-xs font-semibold uppercase text-slate-500">Update Order Status</h3>
            <p class="mt-1 text-[10px] text-slate-400">Note: This affects the entire order status.</p>
            <form method="POST" action="{{ route('chemist.orders.status', $order->order_number) }}" class="mt-3">
                @csrf @method('PATCH')
                <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="mt-3 w-full rounded-lg bg-emerald-600 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 shadow-sm transition-colors">Update Status</button>
            </form>
        </div>
    </aside>
</div>
@endsection
