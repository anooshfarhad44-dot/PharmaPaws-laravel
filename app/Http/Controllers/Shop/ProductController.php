<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $products,
        private readonly CategoryService $categories,
        private readonly WishlistService $wishlist,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'type', 'min_price', 'max_price', 'sort', 'in_stock']);

        return view('shop.products.index', [
            'products' => $this->products->list($filters, 12),
            'categories' => $this->categories->active(),
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $product = $this->products->findBySlug($slug);
        abort_unless($product && $product->is_active, 404);

        return view('shop.products.show', [
            'product' => $product,
            'related' => $this->products->related($product, 4),
            'inWishlist' => $request->user() ? $this->wishlist->contains($request->user(), $product) : false,
        ]);
    }
}
