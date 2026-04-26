<?php

namespace App\Services;

use App\Actions\GenerateOrderNumber;
use App\DTOs\CheckoutData;
use App\Models\Cart;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly ProductRepositoryInterface $products,
        private readonly CartService $cartService,
        private readonly GenerateOrderNumber $orderNumber,
    ) {}

    public function createFromCart(Cart $cart, CheckoutData $checkout): Order
    {
        abort_if($cart->items->isEmpty(), 422, 'Your cart is empty.');

        return DB::transaction(function () use ($cart, $checkout) {
            $totals = $this->cartService->totals($cart);

            $order = $this->orders->create(array_merge(
                $checkout->toOrderArray(),
                $totals,
                [
                    'order_number' => $this->orderNumber->execute(),
                    'user_id' => Auth::id(),
                    'currency' => strtoupper(config('services.stripe.currency', 'usd')),
                    'status' => Order::STATUS_PENDING,
                    'payment_status' => Order::PAYMENT_PENDING,
                    'payment_method' => 'stripe',
                ]
            ));

            foreach ($cart->items as $item) {
                $product = $item->product;
                if (! $product) {
                    continue;
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'total' => round($item->price * $item->quantity, 2),
                ]);
            }

            return $order->fresh(['items', 'user']);
        });
    }

    public function decrementStockForOrder(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product) {
                $this->products->decrementStock($item->product, $item->quantity);
            }
        }
    }

    public function updateStatus(Order $order, string $status): Order
    {
        return $this->orders->updateStatus($order, $status);
    }

    public function markPaid(Order $order): Order
    {
        $order = $this->orders->markPaid($order);
        $this->decrementStockForOrder($order->fresh('items.product'));

        // Send order confirmation email
        Mail::to($order->user->email)->send(new OrderConfirmationMail($order));

        return $order;
    }
}
