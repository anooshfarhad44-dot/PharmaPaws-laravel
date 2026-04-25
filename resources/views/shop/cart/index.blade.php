@extends('layouts.shop')

@section('title', 'Shopping Cart — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-6xl px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-900">Your cart</h1>

    @if ($cart->items->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <p class="text-slate-600">Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-full bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Continue shopping</a>
        </div>
    @else
        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_340px]">
            <div class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                @foreach ($cart->items as $item)
                    <div class="flex items-center gap-4 p-5">
                        <a href="{{ route('products.show', $item->product->slug) }}" class="h-20 w-20 overflow-hidden rounded-xl bg-slate-50">
                            <img src="{{ $item->product->imageUrl() }}" alt="" class="h-full w-full object-cover">
                        </a>
                        <div class="flex-1">
                            <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold text-slate-900 hover:text-emerald-600">{{ $item->product->name }}</a>
                            <p class="text-xs text-slate-500">SKU: {{ $item->product->sku }}</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900">${{ number_format($item->price, 2) }}</p>
                        </div>
                        <form method="POST" action="{{ route('cart.update', $item->id) }}" class="flex items-center rounded-full border border-slate-200">
                            @csrf @method('PATCH')
                            <button formaction="{{ route('cart.update', $item->id) }}" type="button"
                                    onclick="this.parentElement.querySelector('input').stepDown(); this.parentElement.submit();"
                                    class="px-3 py-2 text-slate-600">−</button>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="0"
                                   class="w-12 border-none bg-transparent text-center text-sm focus:outline-none"
                                   onchange="this.form.submit()">
                            <button type="button"
                                    onclick="this.parentElement.querySelector('input').stepUp(); this.parentElement.submit();"
                                    class="px-3 py-2 text-slate-600">+</button>
                        </form>
                        <div class="w-20 text-right font-semibold text-slate-900">${{ number_format($item->lineTotal(), 2) }}</div>
                        <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                            @csrf @method('DELETE')
                            <button class="rounded-full p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600" title="Remove">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
                <div class="flex justify-end bg-slate-50/50 p-4">
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf @method('DELETE')
                        <button class="text-sm text-slate-500 hover:text-rose-600">Clear cart</button>
                    </form>
                </div>
            </div>

            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-base font-semibold text-slate-900">Order summary</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($totals['subtotal'], 2) }}</dd></div>
                    <div class="flex justify-between text-slate-500"><dt>Shipping</dt><dd>{{ $totals['shipping_cost'] > 0 ? '$' . number_format($totals['shipping_cost'], 2) : 'Free' }}</dd></div>
                    <div class="flex justify-between text-slate-500"><dt>Tax (8%)</dt><dd>${{ number_format($totals['tax'], 2) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-bold text-slate-900"><dt>Total</dt><dd>${{ number_format($totals['total'], 2) }}</dd></div>
                </dl>
                <a href="{{ route('checkout.show') }}" class="mt-5 block w-full rounded-full bg-emerald-600 py-2.5 text-center text-sm font-semibold text-white hover:bg-emerald-700">
                    Proceed to checkout
                </a>
                <a href="{{ route('products.index') }}" class="mt-2 block w-full rounded-full border border-slate-200 py-2.5 text-center text-sm font-semibold text-slate-700 hover:border-slate-300">
                    Continue shopping
                </a>
            </aside>
        </div>
    @endif
</section>
@endsection
