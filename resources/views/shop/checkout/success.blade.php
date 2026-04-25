@extends('layouts.shop')

@section('title', 'Order confirmed — PharmaPaws')

@section('content')
<section class="mx-auto mt-10 max-w-2xl px-4 text-center sm:px-6 lg:px-8">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg>
    </div>
    <h1 class="mt-6 text-3xl font-bold text-slate-900">Thank you for your order!</h1>
    <p class="mt-2 text-slate-600">Your payment was successful and your order is now being prepared.</p>

    <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 text-left">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <div class="text-xs text-slate-500">Order number</div>
                <div class="text-lg font-bold text-slate-900">{{ $order->order_number }}</div>
            </div>
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ ucfirst($order->status) }}</span>
        </div>
        <ul class="mt-4 divide-y divide-slate-100 text-sm">
            @foreach ($order->items as $item)
                <li class="flex justify-between py-2">
                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <span class="font-semibold">${{ number_format($item->total, 2) }}</span>
                </li>
            @endforeach
        </ul>
        <dl class="mt-4 space-y-1 border-t border-slate-200 pt-4 text-sm">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($order->subtotal, 2) }}</dd></div>
            <div class="flex justify-between"><dt>Shipping</dt><dd>${{ number_format($order->shipping_cost, 2) }}</dd></div>
            <div class="flex justify-between"><dt>Tax</dt><dd>${{ number_format($order->tax, 2) }}</dd></div>
            <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd>${{ number_format($order->total, 2) }}</dd></div>
        </dl>
    </div>

    <div class="mt-6 flex justify-center gap-3">
        <a href="{{ route('orders.show', $order->order_number) }}" class="rounded-full bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">View order</a>
        <a href="{{ route('products.index') }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">Continue shopping</a>
    </div>
</section>
@endsection
