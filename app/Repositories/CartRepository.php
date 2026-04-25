<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Repositories\Contracts\CartRepositoryInterface;

class CartRepository implements CartRepositoryInterface
{
    public function getOrCreateForUser(int $userId): Cart
    {
        $cart = Cart::with('items.product')->firstOrCreate(['user_id' => $userId]);
        return $cart->load('items.product');
    }

    public function getOrCreateForSession(string $sessionId): Cart
    {
        $cart = Cart::with('items.product')->firstOrCreate(
            ['session_id' => $sessionId, 'user_id' => null]
        );
        return $cart->load('items.product');
    }

    public function addItem(Cart $cart, int $productId, int $quantity, float $price): Cart
    {
        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $item->update([
                'quantity' => $item->quantity + $quantity,
                'price' => $price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $price,
            ]);
        }

        return $cart->load('items.product');
    }

    public function updateItem(Cart $cart, int $itemId, int $quantity): Cart
    {
        $item = $cart->items()->where('id', $itemId)->first();

        if (! $item) {
            return $cart->load('items.product');
        }

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }

        return $cart->load('items.product');
    }

    public function removeItem(Cart $cart, int $itemId): Cart
    {
        CartItem::where('id', $itemId)->where('cart_id', $cart->id)->delete();
        return $cart->load('items.product');
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }
}
