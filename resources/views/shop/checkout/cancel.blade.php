@extends('layouts.shop')

@section('title', 'Payment cancelled — PharmaPaws')

@section('content')
<section class="mx-auto mt-10 max-w-2xl px-4 text-center sm:px-6 lg:px-8">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 text-amber-600">
        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 9v4"/><circle cx="12" cy="17" r="0.5" fill="currentColor"/><path d="M10.3 3.7 2 18a2 2 0 0 0 1.7 3h16.6A2 2 0 0 0 22 18L13.7 3.7a2 2 0 0 0-3.4 0z"/></svg>
    </div>
    <h1 class="mt-6 text-3xl font-bold text-slate-900">Payment cancelled</h1>
    <p class="mt-2 text-slate-600">Your order <strong>{{ $orderNumber }}</strong> was not completed. No charge was made.</p>
    <div class="mt-6 flex justify-center gap-3">
        <a href="{{ route('cart.index') }}" class="rounded-full bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Return to cart</a>
        <a href="{{ route('products.index') }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">Continue shopping</a>
    </div>
</section>
@endsection
