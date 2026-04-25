<?php

namespace App\Http\Controllers\Shop;

use App\DTOs\CheckoutData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\StripePaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $carts,
        private readonly OrderService $orders,
        private readonly StripePaymentService $stripe,
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $cart = $this->carts->current($request);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('shop.checkout.show', [
            'cart' => $cart,
            'totals' => $this->carts->totals($cart),
        ]);
    }

    public function process(CheckoutRequest $request): RedirectResponse
    {
        $cart = $this->carts->current($request);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = $this->orders->createFromCart($cart, CheckoutData::fromArray($request->validated()));

        try {
            $session = $this->stripe->createCheckoutSession(
                $order,
                route('checkout.success'),
                route('checkout.cancel', ['order' => $order->order_number])
            );
        } catch (\Throwable $e) {
            Log::error('Stripe checkout session failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Unable to start payment. Please try again.');
        }

        $this->carts->clear($request);

        return redirect()->away($session->url);
    }

    public function success(Request $request): View|RedirectResponse
    {
        $sessionId = $request->query('session_id');
        if (! $sessionId) {
            return redirect()->route('home');
        }

        $order = $this->stripe->fulfillBySessionId($sessionId);
        if (! $order) {
            return redirect()->route('home')->with('error', 'Payment could not be verified.');
        }

        return view('shop.checkout.success', ['order' => $order]);
    }

    public function cancel(string $order): View
    {
        return view('shop.checkout.cancel', ['orderNumber' => $order]);
    }
}
