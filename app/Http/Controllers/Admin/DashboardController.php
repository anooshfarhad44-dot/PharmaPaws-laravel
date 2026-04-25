<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'orders' => Order::count(),
                'paid_orders' => Order::where('payment_status', Order::PAYMENT_PAID)->count(),
                'revenue' => (float) Order::where('payment_status', Order::PAYMENT_PAID)->sum('total'),
                'products' => Product::count(),
                'active_products' => Product::active()->count(),
                'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'low_stock' => Product::where('stock', '<', 10)->active()->count(),
            ],
            'latestOrders' => Order::with('user')->latest()->limit(8)->get(),
            'topProducts' => Product::orderBy('reviews_count', 'desc')->limit(5)->get(),
        ]);
    }
}
