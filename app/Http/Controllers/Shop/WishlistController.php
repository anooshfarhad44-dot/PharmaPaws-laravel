<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(private readonly WishlistService $wishlist) {}

    public function index(Request $request): View
    {
        return view('shop.wishlist.index', [
            'products' => $this->wishlist->list($request->user()),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $added = $this->wishlist->toggle($request->user(), $product);

        return back()->with('success', $added
            ? "{$product->name} added to wishlist."
            : "{$product->name} removed from wishlist.");
    }
}
