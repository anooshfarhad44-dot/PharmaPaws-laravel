@extends('layouts.admin')
@section('heading', 'Order ' . $order->order_number)
@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← All orders</a>

<div class="mt-4 grid gap-6 lg:grid-cols-[1fr_320px]">
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900">{{ $order->order_number }}</h1>
                <p class="text-xs text-slate-500">{{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ ucfirst($order->status) }}</span>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ ucfirst($order->payment_status) }}</span>
            </div>
        </div>

        <table class="mt-6 w-full text-sm">
            <thead class="text-left text-xs uppercase text-slate-500">
                <tr><th class="py-2">Item</th><th>Chemist</th><th>Qty</th><th class="text-right">Total</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="py-3">
                            <div class="font-medium">{{ $item->product_name }}</div>
                            <div class="text-xs text-slate-500">{{ $item->product_sku }}</div>
                        </td>
                        <td class="py-3">
                            @if($item->product && $item->product->user)
                                <div class="text-xs font-semibold text-blue-600">{{ $item->product->user->pharmacy_name ?? $item->product->user->name }}</div>
                            @else
                                <div class="text-xs text-slate-400 italic">In-house</div>
                            @endif
                        </td>
                        <td class="py-3">{{ $item->quantity }}</td>
                        <td class="py-3 text-right font-semibold">${{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <dl class="ml-auto mt-6 max-w-xs space-y-1 text-sm">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($order->subtotal, 2) }}</dd></div>
            <div class="flex justify-between"><dt>Shipping</dt><dd>${{ number_format($order->shipping_cost, 2) }}</dd></div>
            <div class="flex justify-between"><dt>Tax</dt><dd>${{ number_format($order->tax, 2) }}</dd></div>
            <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-bold"><dt>Total</dt><dd>${{ number_format($order->total, 2) }}</dd></div>
        </dl>
    </div>

    <aside class="space-y-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h3 class="text-xs font-semibold uppercase text-slate-500">Customer</h3>
            <div class="mt-2 text-sm">
                <div class="font-semibold">{{ $order->customer_name }}</div>
                <div class="text-slate-600">{{ $order->customer_email }}</div>
                @if ($order->customer_phone)<div class="text-slate-600">{{ $order->customer_phone }}</div>@endif
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <h3 class="text-xs font-semibold uppercase text-slate-500">Ship to</h3>
            <div class="mt-2 text-sm text-slate-700">
                <div>{{ $order->shipping_address }}</div>
                <div>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</div>
                <div>{{ $order->shipping_country }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.orders.status', $order->order_number) }}" class="rounded-2xl border border-slate-200 bg-white p-5">
            @csrf @method('PATCH')
            <h3 class="text-xs font-semibold uppercase text-slate-500">Update status</h3>
            <select name="status" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="mt-3 w-full rounded-lg bg-emerald-600 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Update</button>
        </form>
    </aside>
</div>
@endsection
