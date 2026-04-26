<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Get monthly revenue data for the last 12 months
        $monthlyRevenue = Order::where('payment_status', Order::PAYMENT_PAID)
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total) as revenue')
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Get monthly orders data for the last 12 months
        $monthlyOrders = Order::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(11))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Get customer registration data for the last 6 months
        $customerGrowth = User::where('role', User::ROLE_CUSTOMER)
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(5))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Get orders by status
        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Get top categories by sales
        $categorySales = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.payment_status', Order::PAYMENT_PAID)
            ->selectRaw('categories.name, SUM(order_items.quantity * order_items.price) as total_sales')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        // Get top chemists by sales
        $topChemists = User::where('role', User::ROLE_CHEMIST)
            ->join('products', 'users.id', '=', 'products.user_id')
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', Order::PAYMENT_PAID)
            ->selectRaw('users.name, SUM(order_items.total) as total_sales')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        // Get chemist statistics
        $chemistProductIds = Product::whereNotNull('user_id')->pluck('id');
        $chemistRevenue = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('order_items.product_id', $chemistProductIds)
            ->where('orders.payment_status', Order::PAYMENT_PAID)
            ->sum('order_items.total');

        return view('admin.dashboard', [
            'stats' => [
                'orders' => Order::count(),
                'paid_orders' => Order::where('payment_status', Order::PAYMENT_PAID)->count(),
                'revenue' => (float) Order::where('payment_status', Order::PAYMENT_PAID)->sum('total'),
                'products' => Product::count(),
                'active_products' => Product::active()->count(),
                'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'low_stock' => Product::where('stock', '<', 10)->active()->count(),
                'chemists' => User::where('role', User::ROLE_CHEMIST)->count(),
                'chemist_products' => Product::whereNotNull('user_id')->count(),
                'chemist_revenue' => (float) $chemistRevenue,
            ],
            'latestOrders' => Order::with('user')->latest()->limit(8)->get(),
            'topProducts' => Product::orderBy('reviews_count', 'desc')->limit(5)->get(),
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyOrders' => $monthlyOrders,
            'customerGrowth' => $customerGrowth,
            'ordersByStatus' => $ordersByStatus,
            'categorySales' => $categorySales,
            'topChemists' => $topChemists,
        ]);
    }
}
