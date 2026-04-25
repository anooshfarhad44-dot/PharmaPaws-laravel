<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;
use Stripe\Webhook;

class StripePaymentService
{
    public function __construct(private readonly OrderService $orders)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function createCheckoutSession(Order $order, string $successUrl, string $cancelUrl): StripeSession
    {
        $lineItems = $order->items->map(function ($item) use ($order) {
            return [
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'product_data' => [
                        'name' => $item->product_name,
                        'description' => $item->product_sku,
                    ],
                    'unit_amount' => (int) round($item->price * 100),
                ],
                'quantity' => $item->quantity,
            ];
        })->toArray();

        if ($order->shipping_cost > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'product_data' => ['name' => 'Shipping'],
                    'unit_amount' => (int) round($order->shipping_cost * 100),
                ],
                'quantity' => 1,
            ];
        }

        if ($order->tax > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'product_data' => ['name' => 'Tax'],
                    'unit_amount' => (int) round($order->tax * 100),
                ],
                'quantity' => 1,
            ];
        }

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',
            'line_items' => $lineItems,
            'customer_email' => $order->customer_email,
            'client_reference_id' => $order->order_number,
            'success_url' => $successUrl . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $cancelUrl,
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        Payment::create([
            'order_id' => $order->id,
            'gateway' => 'stripe',
            'stripe_session_id' => $session->id,
            'amount' => $order->total,
            'currency' => strtoupper($order->currency),
            'status' => Payment::STATUS_PENDING,
        ]);

        return $session;
    }

    public function handleWebhook(string $payload, ?string $signature): void
    {
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = $secret
                ? Webhook::constructEvent($payload, (string) $signature, $secret)
                : json_decode($payload, false, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            abort(400, 'Invalid Stripe webhook payload: ' . $e->getMessage());
        }

        $type = is_object($event) ? $event->type : ($event['type'] ?? null);
        $object = is_object($event) ? $event->data->object : ($event['data']['object'] ?? null);

        match ($type) {
            'checkout.session.completed' => $this->markSessionPaid($object),
            'checkout.session.expired' => $this->markSessionFailed($object),
            'payment_intent.payment_failed' => $this->markIntentFailed($object),
            default => null,
        };
    }

    public function fulfillBySessionId(string $sessionId): ?Order
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = StripeSession::retrieve($sessionId);
        } catch (\Throwable) {
            return null;
        }

        if (($session->payment_status ?? null) !== 'paid') {
            return null;
        }

        return $this->markSessionPaid($session);
    }

    protected function markSessionPaid(object|array $session): ?Order
    {
        $sessionId = is_object($session) ? $session->id : ($session['id'] ?? null);
        if (! $sessionId) {
            return null;
        }

        $payment = Payment::where('stripe_session_id', $sessionId)->first();
        if (! $payment) {
            return null;
        }

        $intent = is_object($session) ? ($session->payment_intent ?? null) : ($session['payment_intent'] ?? null);

        $payment->update([
            'status' => Payment::STATUS_SUCCEEDED,
            'stripe_payment_intent' => $intent,
            'transaction_id' => $intent,
            'raw_response' => is_object($session) ? $session->toArray() : $session,
        ]);

        if ($payment->order && $payment->order->payment_status !== Order::PAYMENT_PAID) {
            return $this->orders->markPaid($payment->order);
        }

        return $payment->order;
    }

    protected function markSessionFailed(object|array $session): void
    {
        $sessionId = is_object($session) ? $session->id : ($session['id'] ?? null);
        if (! $sessionId) {
            return;
        }

        $payment = Payment::where('stripe_session_id', $sessionId)->first();
        if ($payment) {
            $payment->update(['status' => Payment::STATUS_FAILED]);
            if ($payment->order) {
                $payment->order->update(['payment_status' => Order::PAYMENT_FAILED]);
            }
        }
    }

    protected function markIntentFailed(object|array $intent): void
    {
        $id = is_object($intent) ? $intent->id : ($intent['id'] ?? null);
        if (! $id) {
            return;
        }

        $payment = Payment::where('stripe_payment_intent', $id)->first();
        if ($payment) {
            $payment->update(['status' => Payment::STATUS_FAILED]);
        }
    }
}
