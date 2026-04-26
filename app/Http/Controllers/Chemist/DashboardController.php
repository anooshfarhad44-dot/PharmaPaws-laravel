<?php

namespace App\Http\Controllers\Chemist;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Get products added by this chemist
        $productsCount = Product::where('user_id', $user->id)->count();
        $activeProductsCount = Product::where('user_id', $user->id)->active()->count();
        $lowStockCount = Product::where('user_id', $user->id)->where('stock', '<', 10)->active()->count();

        // Get orders containing products from this chemist
        $chemistProductIds = Product::where('user_id', $user->id)->pluck('id');

        $ordersQuery = Order::whereHas('items', function ($query) use ($chemistProductIds) {
            $query->whereIn('product_id', $chemistProductIds);
        });

        $totalOrders = $ordersQuery->count();
        $paidOrders = (clone $ordersQuery)->where('payment_status', Order::PAYMENT_PAID)->count();

        // Calculate revenue only for this chemist's products
        $revenue = OrderItem::whereIn('product_id', $chemistProductIds)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', Order::PAYMENT_PAID);
            })
            ->sum('total');

        // Monthly revenue for this chemist's products
        $monthlyRevenue = OrderItem::whereIn('product_id', $chemistProductIds)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', Order::PAYMENT_PAID);
            })
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total) as revenue')
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Latest orders containing this chemist's products
        $latestOrders = Order::whereHas('items', function ($query) use ($chemistProductIds) {
            $query->whereIn('product_id', $chemistProductIds);
        })
        ->with(['user', 'items' => function($query) use ($chemistProductIds) {
            $query->whereIn('product_id', $chemistProductIds);
        }])
        ->latest()
        ->limit(8)
        ->get();

        // Top products for this chemist by sales volume
        $topProducts = Product::where('user_id', $user->id)
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', Order::PAYMENT_PAID)
            ->selectRaw('products.name, SUM(order_items.quantity) as total_sold, SUM(order_items.total) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('chemist.dashboard', [
            'stats' => [
                'orders' => $totalOrders,
                'paid_orders' => $paidOrders,
                'revenue' => (float) $revenue,
                'products' => $productsCount,
                'active_products' => $activeProductsCount,
                'low_stock' => $lowStockCount,
            ],
            'latestOrders' => $latestOrders,
            'monthlyRevenue' => $monthlyRevenue,
            'topProducts' => $topProducts,
        ]);
    }
}
