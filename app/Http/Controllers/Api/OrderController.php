<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly OrderRepositoryInterface $orders) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orders->paginateForUser($request->user()->id, 10);

        return OrderResource::collection($orders)->response();
    }

    public function show(Request $request, string $orderNumber): JsonResponse
    {
        $order = $this->orders->findByOrderNumber($orderNumber);
        abort_unless($order, 404);
        abort_if($order->user_id !== $request->user()->id, 403);

        return (new OrderResource($order))->response();
    }
}
