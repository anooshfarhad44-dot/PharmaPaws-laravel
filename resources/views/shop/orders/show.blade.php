@extends('layouts.shop')

@section('title', 'Order ' . $order->order_number . ' — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-4xl px-4 sm:px-6 lg:px-8">
    <a href="{{ route('orders.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Back to orders</a>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs text-slate-500">Order number</div>
                <h1 class="text-xl font-bold text-slate-900">{{ $order->order_number }}</h1>
                <div class="text-xs text-slate-500">Placed {{ $order->created_at->format('M j, Y \a\t g:i A') }}</div>
            </div>
            <div class="flex gap-2">
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($order->status) }}</span>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ ucfirst($order->payment_status) }}</span>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl bg-slate-50 p-4 text-sm">
                <div class="text-xs font-semibold uppercase text-slate-500">Ship to</div>
                <div class="mt-1 font-medium text-slate-900">{{ $order->customer_name }}</div>
                <div class="text-slate-600">{{ $order->shipping_address }}</div>
                <div class="text-slate-600">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</div>
                <div class="text-slate-600">{{ $order->shipping_country }}</div>
            </div>
            <div class="rounded-xl bg-slate-50 p-4 text-sm">
                <div class="text-xs font-semibold uppercase text-slate-500">Contact</div>
                <div class="mt-1 text-slate-900">{{ $order->customer_email }}</div>
                @if ($order->customer_phone)<div class="text-slate-600">{{ $order->customer_phone }}</div>@endif
            </div>
        </div>

        <table class="mt-6 w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-500">
                    <th class="py-2">Item</th><th class="py-2">Qty</th><th class="py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="border-b border-slate-100">
                        <td class="py-3">
                            <div class="font-medium text-slate-900">{{ $item->product_name }}</div>
                            <div class="text-xs text-slate-500">{{ $item->product_sku }} · ${{ number_format($item->price, 2) }} each</div>
                        </td>
                        <td class="py-3">{{ $item->quantity }}</td>
                        <td class="py-3 text-right font-semibold">${{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <dl class="mt-6 ml-auto max-w-sm space-y-1 text-sm">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($order->subtotal, 2) }}</dd></div>
            <div class="flex justify-between"><dt>Shipping</dt><dd>${{ number_format($order->shipping_cost, 2) }}</dd></div>
            <div class="flex justify-between"><dt>Tax</dt><dd>${{ number_format($order->tax, 2) }}</dd></div>
            <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-bold"><dt>Total</dt><dd>${{ number_format($order->total, 2) }} {{ $order->currency }}</dd></div>
        </dl>
    </div>
</section>
@endsection
