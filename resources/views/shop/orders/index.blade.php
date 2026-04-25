@extends('layouts.shop')

@section('title', 'My orders — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-5xl px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-900">My orders</h1>

    @if ($orders->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
            You haven't placed any orders yet.
        </div>
    @else
        <div class="mt-6 space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order->order_number) }}"
                   class="block rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-emerald-300 hover:shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="text-xs text-slate-500">Order #</div>
                            <div class="font-semibold text-slate-900">{{ $order->order_number }}</div>
                            <div class="text-xs text-slate-500">{{ $order->created_at->format('M j, Y') }}</div>
                        </div>
                        <div class="text-sm text-slate-600">{{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}</div>
                        <div class="font-bold text-slate-900">${{ number_format($order->total, 2) }}</div>
                        <span class="rounded-full bg-{{ $order->statusColor() }}-100 px-3 py-1 text-xs font-semibold text-{{ $order->statusColor() }}-700">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</section>
@endsection
