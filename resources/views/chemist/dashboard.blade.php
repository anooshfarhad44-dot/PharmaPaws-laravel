@extends('layouts.chemist')

@section('heading', 'Chemist Dashboard')

@push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @php
        $cards = [
            ['label' => 'Total Orders',   'value' => $stats['orders'],         'color' => 'emerald', 'icon' => 'M16 11V7a4 4 0 0 0-8 0v4M5 9h14l-1 12H6L5 9z'],
            ['label' => 'Revenue',        'value' => '$' . number_format($stats['revenue'], 2), 'color' => 'blue', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['label' => 'My Products',    'value' => $stats['products'],       'color' => 'orange', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['label' => 'Low Stock',      'value' => $stats['low_stock'],      'color' => 'rose', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
        ];
    @endphp
    @foreach ($cards as $c)
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase text-slate-500">{{ $c['label'] }}</div>
                    <div class="mt-2 text-3xl font-bold text-slate-900">{{ $c['value'] }}</div>
                </div>
                <div class="rounded-full bg-{{ $c['color'] }}-100 p-3">
                    <svg class="h-6 w-6 text-{{ $c['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['icon'] }}"/>
                    </svg>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Charts Section -->
<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <!-- Revenue Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">My Revenue Trend (12 Months)</h2>
        <div class="mt-4 h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Top Products Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Top Products by Sales</h2>
        <div class="mt-4 h-64">
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>
</div>

<!-- Latest Orders Section -->
<div class="mt-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Latest Orders (My Products)</h2>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500">
                    <tr><th class="py-2">Order #</th><th>Customer</th><th>Items</th><th>Status</th><th class="text-right">My Total</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($latestOrders as $order)
                        <tr>
                            <td class="py-2"><span class="font-semibold text-emerald-600">{{ $order->order_number }}</span></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>
                                <ul class="text-xs">
                                    @foreach($order->items as $item)
                                        <li>{{ $item->quantity }}x {{ $item->product_name }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td><span class="rounded-full bg-{{ $order->statusColor() }}-100 px-2 py-0.5 text-xs font-semibold text-{{ $order->statusColor() }}-700">{{ ucfirst($order->status) }}</span></td>
                            <td class="text-right font-semibold">${{ number_format($order->items->sum('total'), 2) }}</td>
                        </tr>
                    @endforeach
                    @if ($latestOrders->isEmpty())
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No orders yet.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@if ($stats['low_stock'] > 0)
    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
        <strong>{{ $stats['low_stock'] }} products</strong> are low on stock (&lt; 10 units).
        <a href="{{ route('chemist.products.index') }}" class="ml-2 underline">Review inventory →</a>
    </div>
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyRevenue->map(fn($r) => date('M Y', mktime(0, 0, 0, $r->month, 1, $r->year)))) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($monthlyRevenue->pluck('revenue')) !!},
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Top Products Chart
    const productsCtx = document.getElementById('topProductsChart').getContext('2d');
    new Chart(productsCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topProducts->pluck('name')) !!},
            datasets: [{
                label: 'Units Sold',
                data: {!! json_encode($topProducts->pluck('total_sold')) !!},
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderColor: 'rgb(16, 185, 129)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
