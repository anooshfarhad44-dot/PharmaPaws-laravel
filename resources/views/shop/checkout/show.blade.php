@extends('layouts.shop')

@section('title', 'Checkout — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-6xl px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-900">Checkout</h1>

    <form method="POST" action="{{ route('checkout.process') }}" class="mt-6 grid gap-8 lg:grid-cols-[1fr_340px]">
        @csrf

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-base font-semibold text-slate-900">Contact information</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Full name</label>
                        <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                        @error('customer_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Email</label>
                        <input type="email" name="customer_email" required value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @error('customer_email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold uppercase text-slate-500">Phone (optional)</label>
                        <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-base font-semibold text-slate-900">Shipping address</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold uppercase text-slate-500">Street address</label>
                        <input type="text" name="shipping_address" required value="{{ old('shipping_address') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @error('shipping_address')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">City</label>
                        <input type="text" name="shipping_city" required value="{{ old('shipping_city') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">State / Province</label>
                        <input type="text" name="shipping_state" value="{{ old('shipping_state') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Postal code</label>
                        <input type="text" name="shipping_postal_code" required value="{{ old('shipping_postal_code') }}"
                               class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Country</label>
                        <select name="shipping_country" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                            <option value="US" selected>United States</option>
                            <option value="CA">Canada</option>
                            <option value="GB">United Kingdom</option>
                            <option value="AU">Australia</option>
                            <option value="DE">Germany</option>
                            <option value="FR">France</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold uppercase text-slate-500">Notes (optional)</label>
                        <textarea name="notes" rows="3" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-base font-semibold text-slate-900">Payment</h2>
                <p class="mt-2 text-sm text-slate-600">You'll be securely redirected to Stripe to complete your payment. We never store your card details.</p>
                <div class="mt-4 flex items-center gap-3 rounded-lg bg-slate-50 px-4 py-3">
                    <svg class="h-6 w-12" viewBox="0 0 60 24"><text x="0" y="18" font-family="Arial" font-weight="700" font-size="18" fill="#635bff">stripe</text></svg>
                    <span class="text-sm text-slate-600">Visa, Mastercard, Amex &amp; more</span>
                </div>
            </div>
        </div>

        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 lg:sticky lg:top-24">
            <h2 class="text-base font-semibold text-slate-900">Your order</h2>
            <ul class="mt-4 space-y-3 text-sm">
                @foreach ($cart->items as $item)
                    <li class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-medium text-slate-900">{{ $item->product->name }}</div>
                            <div class="text-xs text-slate-500">Qty: {{ $item->quantity }}</div>
                        </div>
                        <div class="font-semibold">${{ number_format($item->lineTotal(), 2) }}</div>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-5 space-y-2 border-t border-slate-200 pt-4 text-sm">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>${{ number_format($totals['subtotal'], 2) }}</dd></div>
                <div class="flex justify-between text-slate-500"><dt>Shipping</dt><dd>{{ $totals['shipping_cost'] > 0 ? '$' . number_format($totals['shipping_cost'], 2) : 'Free' }}</dd></div>
                <div class="flex justify-between text-slate-500"><dt>Tax</dt><dd>${{ number_format($totals['tax'], 2) }}</dd></div>
                <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-bold text-slate-900"><dt>Total</dt><dd>${{ number_format($totals['total'], 2) }}</dd></div>
            </dl>
            <button type="submit" class="mt-5 w-full rounded-full bg-emerald-600 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                Pay with Stripe
            </button>
            <a href="{{ route('cart.index') }}" class="mt-2 block text-center text-xs text-slate-500 hover:text-slate-700">← Return to cart</a>
        </aside>
    </form>
</section>
@endsection
