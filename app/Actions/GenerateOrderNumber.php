<?php

namespace App\Actions;

use App\Models\Order;
use Illuminate\Support\Str;

class GenerateOrderNumber
{
    public function execute(): string
    {
        do {
            $number = 'PP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
