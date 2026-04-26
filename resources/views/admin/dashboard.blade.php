@extends('layouts.admin')

@section('heading', 'Dashboard')

@push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @php
        $cards = [
            ['label' => 'Total Orders',   'value' => $stats['orders'],         'color' => 'emerald', 'icon' => 'M16 11V7a4 4 0 0 0-8 0v4M5 9h14l-1 12H6L5 9z'],
            ['label' => 'Revenue',        'value' => '$' . number_format($stats['revenue'], 2), 'color' => 'blue', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
            ['label' => 'Active Products','value' => $stats['active_products'],'color' => 'orange', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['label' => 'Customers',      'value' => $stats['customers'],      'color' => 'slate', 'icon' => 'M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm6 3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM7 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0z'],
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
        <h2 class="text-lg font-semibold text-slate-900">Revenue Trend (12 Months)</h2>
        <div class="mt-4 h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Orders Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Orders Trend (12 Months)</h2>
        <div class="mt-4 h-64">
            <canvas id="ordersChart"></canvas>
        </div>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <!-- Customer Growth Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Customer Growth (6 Months)</h2>
        <div class="mt-4 h-64">
            <canvas id="customerGrowthChart"></canvas>
        </div>
    </div>

    <!-- Order Status Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Orders by Status</h2>
        <div class="mt-4 h-64">
            <canvas id="orderStatusChart"></canvas>
        </div>
    </div>

    <!-- Category Sales Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Top Categories by Sales</h2>
        <div class="mt-4 h-64">
            <canvas id="categorySalesChart"></canvas>
        </div>
    </div>

    <!-- Top Chemists Chart -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Top Chemists by Revenue</h2>
        <div class="mt-4 h-64">
            <canvas id="topChemistsChart"></canvas>
        </div>
    </div>
</div>

<!-- Tables Section -->
<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-2">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900">Latest Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-emerald-600">View all</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500">
                    <tr><th class="py-2">Order #</th><th>Customer</th><th>Status</th><th class="text-right">Total</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($latestOrders as $order)
                        <tr>
                            <td class="py-2"><a href="{{ route('admin.orders.show', $order->order_number) }}" class="font-semibold text-emerald-600">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td><span class="rounded-full bg-{{ $order->statusColor() }}-100 px-2 py-0.5 text-xs font-semibold text-{{ $order->statusColor() }}-700">{{ ucfirst($order->status) }}</span></td>
                            <td class="text-right font-semibold">${{ number_format($order->total, 2) }}</td>
                        </tr>
                    @endforeach
                    @if ($latestOrders->isEmpty())
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">No orders yet.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Top Products</h2>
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

    <!-- Chemist Insights Section -->
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Chemist-Manager Overview</h2>
            <div class="flex items-center gap-2">
                <span class="inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
                <span class="text-sm font-medium text-slate-600">{{ $stats['chemists'] }} Registered Chemists</span>
            </div>
        </div>
        
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <div class="text-xs font-semibold uppercase text-slate-500">Chemist Products</div>
                <div class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['chemist_products'] }}</div>
                <div class="mt-1 text-xs text-slate-500">Listed by independent chemists</div>
            </div>
            
            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <div class="text-xs font-semibold uppercase text-slate-500">Chemist Revenue</div>
                <div class="mt-2 text-2xl font-bold text-slate-900">${{ number_format($stats['chemist_revenue'], 2) }}</div>
                <div class="mt-1 text-xs text-slate-500">Total sales from chemist products</div>
            </div>

            <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                <div class="text-xs font-semibold uppercase text-slate-500">Platform Revenue</div>
                @php
                    $platformRevenue = $stats['revenue'] - $stats['chemist_revenue'];
                @endphp
                <div class="mt-2 text-2xl font-bold text-slate-900">${{ number_format($platformRevenue, 2) }}</div>
                <div class="mt-1 text-xs text-slate-500">Revenue from in-house products</div>
            </div>
        </div>
    </div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    };

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyRevenue->map(fn($r) => date('M Y', mktime(0, 0, 0, $r->month, 1, $r->year)))) !!}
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
            ...chartOptions,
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

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    new Chart(ordersCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyOrders->map(fn($o) => date('M Y', mktime(0, 0, 0, $o->month, 1, $o->year)))) !!},
            datasets: [{
                label: 'Orders',
                data: {!! json_encode($monthlyOrders->pluck('count')) !!},
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderColor: 'rgb(16, 185, 129)',
                borderWidth: 1
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Customer Growth Chart
    const customerCtx = document.getElementById('customerGrowthChart').getContext('2d');
    new Chart(customerCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($customerGrowth->map(fn($c) => date('M Y', mktime(0, 0, 0, $c->month, 1, $c->year)))) !!},,
            datasets: [{
                label: 'New Customers',
                data: {!! json_encode($customerGrowth->pluck('count')) !!},
                borderColor: 'rgb(99, 102, 241)',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Order Status Chart
    const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
    const statusData = {!! json_encode($ordersByStatus) !!};
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData).map(item => item.count),
                backgroundColor: [
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(99, 102, 241, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(156, 163, 175, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Category Sales Chart
    const categoryCtx = document.getElementById('categorySalesChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($categorySales->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($categorySales->pluck('total_sales')) !!},
                backgroundColor: [
                    'rgba(251, 146, 60, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(14, 165, 233, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Top Chemists Chart
    const chemistsCtx = document.getElementById('topChemistsChart').getContext('2d');
    new Chart(chemistsCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topChemists->pluck('name')) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($topChemists->pluck('total_sales')) !!},
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            }]
        },
        options: {
            ...chartOptions,
            indexAxis: 'y',
            scales: {
                x: {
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
});
</script>
@endpush
@endsection
