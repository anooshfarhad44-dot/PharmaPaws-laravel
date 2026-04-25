<?php

namespace App\Services;

use App\Actions\CalculateCartTotals;
use App\Models\Cart;
use App\Models\Product;
use App\Repositories\Contracts\CartRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function __construct(
        private readonly CartRepositoryInterface $carts,
        private readonly CalculateCartTotals $calculateTotals,
    ) {}

    public function current(Request $request): Cart
    {
        if (Auth::check()) {
            $cart = $this->carts->getOrCreateForUser(Auth::id());
            $this->mergeGuestCartIfAny($request, $cart);
            return $cart->load('items.product');
        }

        $sessionId = $this->sessionKey($request);
        return $this->carts->getOrCreateForSession($sessionId);
    }

    public function add(Request $request, Product $product, int $quantity = 1): Cart
    {
        abort_unless($product->is_active, 404);
        abort_if($product->stock < $quantity, 422, 'Not enough stock available.');

        $cart = $this->current($request);
        return $this->carts->addItem($cart, $product->id, $quantity, (float) $product->price);
    }

    public function updateItem(Request $request, int $itemId, int $quantity): Cart
    {
        $cart = $this->current($request);
        return $this->carts->updateItem($cart, $itemId, $quantity);
    }

    public function removeItem(Request $request, int $itemId): Cart
    {
        $cart = $this->current($request);
        return $this->carts->removeItem($cart, $itemId);
    }

    public function clear(Request $request): void
    {
        $this->carts->clear($this->current($request));
    }

    public function totals(Cart $cart): array
    {
        return $this->calculateTotals->execute($cart);
    }

    protected function sessionKey(Request $request): string
    {
        if (! $request->session()->has('cart_token')) {
            $request->session()->put('cart_token', bin2hex(random_bytes(16)));
        }
        return $request->session()->get('cart_token');
    }

    protected function mergeGuestCartIfAny(Request $request, Cart $userCart): void
    {
        $sessionToken = $request->session()->get('cart_token');
        if (! $sessionToken) {
            return;
        }

        $guestCart = Cart::with('items')->where('session_id', $sessionToken)->whereNull('user_id')->first();
        if (! $guestCart || $guestCart->id === $userCart->id) {
            return;
        }

        foreach ($guestCart->items as $item) {
            $this->carts->addItem($userCart, $item->product_id, $item->quantity, (float) $item->price);
        }

        $guestCart->delete();
        $request->session()->forget('cart_token');
    }
}
