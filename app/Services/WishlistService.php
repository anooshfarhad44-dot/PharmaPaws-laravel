<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;

class WishlistService
{
    public function toggle(User $user, Product $product): bool
    {
        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return false;
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        return true;
    }

    public function list(User $user)
    {
        return $user->wishlistProducts()->with('category')->latest('wishlists.created_at')->paginate(12);
    }

    public function contains(User $user, Product $product): bool
    {
        return Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists();
    }

    public function getWishlistIds(User $user): array
    {
        return Wishlist::where('user_id', $user->id)
            ->pluck('product_id')
            ->toArray();
    }
}
