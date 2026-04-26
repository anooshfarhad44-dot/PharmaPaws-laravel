<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;

    public function findById(int $id): ?Order;

    public function findByOrderNumber(string $orderNumber): ?Order;

    public function findByStripeSession(string $sessionId): ?Order;

    public function paginateForUser(int $userId, int $perPage = 10): LengthAwarePaginator;

    public function paginateAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function paginateForChemist(int $chemistId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function updateStatus(Order $order, string $status): Order;

    public function markPaid(Order $order): Order;

    public function countForUser(int $userId): int;

    public function totalSpentForUser(int $userId): float;

    public function countByStatusForUser(int $userId, string $status): int;
}
