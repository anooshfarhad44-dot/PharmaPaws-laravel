<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\Product;
use App\Models\Wishlist;

echo "=== Wishlist Debug ===\n";

// Check database connection
try {
    $users = User::count();
    echo "Total users: $users\n";
    
    $products = Product::count();
    echo "Total products: $products\n";
    
    $wishlists = Wishlist::count();
    echo "Total wishlist records: $wishlists\n";
    
    // Get customer user (ID 2)
    $user = User::find(2);
    if (!$user) {
        echo "ERROR: User with ID 2 not found\n";
        exit;
    }
    
    echo "Customer: " . $user->name . " (ID: " . $user->id . ")\n";
    
    // Check wishlist items directly
    $wishlistItems = Wishlist::where('user_id', $user->id)->get();
    echo "Direct wishlist query count: " . $wishlistItems->count() . "\n";
    
    // Check relationship method
    $wishlistCount = $user->wishlist()->count();
    echo "Wishlist relationship count: " . $wishlistCount . "\n";
    
    $wishlistProductsCount = $user->wishlistProducts()->count();
    echo "WishlistProducts relationship count: " . $wishlistProductsCount . "\n";
    
    if ($wishlistItems->count() > 0) {
        echo "Wishlist items found:\n";
        foreach ($wishlistItems as $item) {
            echo "- Product ID: " . $item->product_id . ", Created: " . $item->created_at . "\n";
        }
    } else {
        echo "No wishlist items found\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
