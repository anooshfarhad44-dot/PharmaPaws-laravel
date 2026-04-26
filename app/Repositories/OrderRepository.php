<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function findById(int $id): ?Order
    {
        return Order::with(['items.product.user', 'payment', 'user'])->find($id);
    }

    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return Order::with(['items.product.user', 'payment', 'user'])->where('order_number', $orderNumber)->first();
    }

    public function findByStripeSession(string $sessionId): ?Order
    {
        return Order::whereHas('payments', fn ($q) => $q->where('stripe_session_id', $sessionId))->first();
    }

    public function paginateForUser(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Order::with('items')
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function paginateAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Order::with(['user', 'items']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (! empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('order_number', 'like', "%{$filters['search']}%")
                    ->orWhere('customer_email', 'like', "%{$filters['search']}%")
                    ->orWhere('customer_name', 'like', "%{$filters['search']}%");
            });
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function paginateForChemist(int $chemistId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Order::with(['user', 'items.product'])
            ->whereHas('items.product', function ($q) use ($chemistId) {
                $q->where('user_id', $chemistId);
            });

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('order_number', 'like', "%{$filters['search']}%")
                    ->orWhere('customer_email', 'like', "%{$filters['search']}%")
                    ->orWhere('customer_name', 'like', "%{$filters['search']}%");
            });
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function updateStatus(Order $order, string $status): Order
    {
        $order->update(['status' => $status]);

        if ($status === Order::STATUS_SHIPPED && ! $order->shipped_at) {
            $order->update(['shipped_at' => now()]);
        }

        if ($status === Order::STATUS_DELIVERED && ! $order->delivered_at) {
            $order->update(['delivered_at' => now()]);
        }

        return $order->fresh();
    }

    public function markPaid(Order $order): Order
    {
        $order->update([
            'status' => Order::STATUS_PAID,
            'payment_status' => Order::PAYMENT_PAID,
            'paid_at' => now(),
        ]);

        return $order->fresh();
    }

    public function countForUser(int $userId): int
    {
        return Order::where('user_id', $userId)->count();
    }

    public function totalSpentForUser(int $userId): float
    {
        return Order::where('user_id', $userId)
            ->where('payment_status', Order::PAYMENT_PAID)
            ->sum('total');
    }

    public function countByStatusForUser(int $userId, string $status): int
    {
        return Order::where('user_id', $userId)
            ->where('status', $status)
            ->count();
    }
}
