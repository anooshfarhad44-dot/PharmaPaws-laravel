<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderRepositoryInterface $orders) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $orders = $this->orders->paginateForUser($user->id, 10);
        
        // Calculate customer statistics
        $stats = [
            'total_orders' => $this->orders->countForUser($user->id),
            'total_spent' => $this->orders->totalSpentForUser($user->id),
            'pending_orders' => $this->orders->countByStatusForUser($user->id, \App\Models\Order::STATUS_PENDING),
            'completed_orders' => $this->orders->countByStatusForUser($user->id, \App\Models\Order::STATUS_DELIVERED),
            'wishlist_count' => $user->wishlist()->count(),
            'cart_count' => $user->cart ? $user->cart->items()->count() : 0,
        ];

        return view('shop.orders.index', [
            'orders' => $orders,
            'stats' => $stats,
        ]);
    }

    public function show(Request $request, string $orderNumber): View
    {
        $order = $this->orders->findByOrderNumber($orderNumber);
        abort_unless($order, 404);
        abort_if($order->user_id !== $request->user()->id, 403);

        return view('shop.orders.show', ['order' => $order]);
    }
}
