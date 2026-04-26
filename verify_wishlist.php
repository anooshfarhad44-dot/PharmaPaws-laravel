<?php

use App\Models\User;
use App\Models\Product;
use App\Services\WishlistService;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get a user and a product
$user = User::first();
$product = Product::first();

if (!$user || !$product) {
    echo "User or Product not found. Please seed the database first.\n";
    exit(1);
}

$wishlistService = app(WishlistService::class);

echo "Testing wishlist for User: {$user->email} and Product: {$product->name}\n";

// Check initial state
$initialCount = DB::table('wishlists')->where('user_id', $user->id)->where('product_id', $product->id)->count();
echo "Initial count: $initialCount\n";

// Toggle (Add)
echo "Toggling wishlist (Add)...\n";
$wishlistService->toggle($user, $product);
$afterAddCount = DB::table('wishlists')->where('user_id', $user->id)->where('product_id', $product->id)->count();
echo "Count after add: $afterAddCount\n";

// Toggle (Remove)
echo "Toggling wishlist (Remove)...\n";
$wishlistService->toggle($user, $product);
$afterRemoveCount = DB::table('wishlists')->where('user_id', $user->id)->where('product_id', $product->id)->count();
echo "Count after remove: $afterRemoveCount\n";

if ($afterAddCount === 1 && $afterRemoveCount === 0) {
    echo "Wishlist functionality verified successfully!\n";
} else {
    echo "Wishlist functionality verification failed.\n";
}
