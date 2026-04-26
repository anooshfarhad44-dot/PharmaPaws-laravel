<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\Product;

// Test wishlist functionality
$user = User::find(2); // Customer user
$product = Product::first(); // Get any product

echo "User: " . $user->name . "\n";
echo "Wishlist count (direct): " . $user->wishlist()->count() . "\n";
echo "Wishlist count (relationship): " . $user->wishlistProducts()->count() . "\n";

// Test adding to wishlist
if ($product) {
    $wishlist = new \App\Models\Wishlist();
    $wishlist->user_id = $user->id;
    $wishlist->product_id = $product->id;
    $wishlist->save();
    
    echo "Added product to wishlist. New count: " . $user->wishlist()->count() . "\n";
    
    // Check if it exists in database
    $exists = \App\Models\Wishlist::where('user_id', $user->id)
        ->where('product_id', $product->id)
        ->exists();
    
    echo "Product exists in database: " . ($exists ? 'YES' : 'NO') . "\n";
}
