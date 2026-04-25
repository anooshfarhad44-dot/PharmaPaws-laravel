<?php

namespace App\Repositories\Contracts;

use App\Models\Cart;

interface CartRepositoryInterface
{
    public function getOrCreateForUser(int $userId): Cart;

    public function getOrCreateForSession(string $sessionId): Cart;

    public function addItem(Cart $cart, int $productId, int $quantity, float $price): Cart;

    public function updateItem(Cart $cart, int $itemId, int $quantity): Cart;

    public function removeItem(Cart $cart, int $itemId): Cart;

    public function clear(Cart $cart): void;
}
