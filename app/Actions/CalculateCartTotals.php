<?php

namespace App\Actions;

use App\Models\Cart;

class CalculateCartTotals
{
    public const TAX_RATE = 0.08;
    public const SHIPPING_FLAT = 5.00;
    public const FREE_SHIPPING_THRESHOLD = 50.00;

    public function execute(Cart $cart): array
    {
        $subtotal = $cart->subtotal();
        $shipping = $subtotal >= self::FREE_SHIPPING_THRESHOLD ? 0 : self::SHIPPING_FLAT;
        $tax = round($subtotal * self::TAX_RATE, 2);
        $total = round($subtotal + $tax + $shipping, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'tax' => $tax,
            'shipping_cost' => $shipping,
            'discount' => 0.00,
            'total' => $total,
        ];
    }
}
