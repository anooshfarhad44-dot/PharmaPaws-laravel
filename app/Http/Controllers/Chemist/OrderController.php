<?php

namespace App\Http\Controllers\Chemist;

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
        return view('chemist.orders.index', [
            'orders' => $this->orders->paginateForChemist(
                auth()->id(),
                $request->only(['search', 'status']),
                20
            ),
            'filters' => $request->only(['search', 'status']),
            'statuses' => Order::statuses(),
        ]);
    }

    public function show(string $orderNumber): View
    {
        $order = $this->orders->findByOrderNumber($orderNumber);
        abort_unless($order, 404);

        // Check if the order contains any products belonging to this chemist
        $hasChemistProducts = $order->items()->whereHas('product', function ($query) {
            $query->where('user_id', auth()->id());
        })->exists();

        abort_unless($hasChemistProducts, 403);

        return view('chemist.orders.show', [
            'order' => $order,
            'statuses' => Order::statuses(),
        ]);
    }

    public function updateStatus(Request $request, string $orderNumber): RedirectResponse
    {
        $order = $this->orders->findByOrderNumber($orderNumber);
        abort_unless($order, 404);

        // Check if the order contains any products belonging to this chemist
        $hasChemistProducts = $order->items()->whereHas('product', function ($query) {
            $query->where('user_id', auth()->id());
        })->exists();

        abort_unless($hasChemistProducts, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(Order::statuses())],
        ]);

        $this->service->updateStatus($order, $data['status']);

        return back()->with('success', 'Order status updated.');
    }
}
