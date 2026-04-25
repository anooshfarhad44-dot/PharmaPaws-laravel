<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly OrderService $service,
    ) {}

    public function index(Request $request): View
    {
        return view('admin.orders.index', [
            'orders' => $this->orders->paginateAll(
                $request->only(['search', 'status', 'payment_status']),
                20
            ),
            'filters' => $request->only(['search', 'status', 'payment_status']),
            'statuses' => Order::statuses(),
        ]);
    }

    public function show(string $orderNumber): View
    {
        $order = $this->orders->findByOrderNumber($orderNumber);
        abort_unless($order, 404);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::statuses(),
        ]);
    }

    public function updateStatus(Request $request, string $orderNumber): RedirectResponse
    {
        $order = $this->orders->findByOrderNumber($orderNumber);
        abort_unless($order, 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(Order::statuses())],
        ]);

        $this->service->updateStatus($order, $data['status']);

        return back()->with('success', 'Order status updated.');
    }
}
