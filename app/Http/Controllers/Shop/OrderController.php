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
        return view('shop.orders.index', [
            'orders' => $this->orders->paginateForUser($request->user()->id, 10),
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
