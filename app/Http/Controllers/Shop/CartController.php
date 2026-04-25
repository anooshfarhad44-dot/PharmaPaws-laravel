<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $carts) {}

    public function index(Request $request): View
    {
        $cart = $this->carts->current($request);

        return view('shop.cart.index', [
            'cart' => $cart,
            'totals' => $this->carts->totals($cart),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $this->carts->add($request, $product, $quantity);

        return back()->with('success', "{$product->name} added to cart.");
    }

    public function update(Request $request, int $itemId): RedirectResponse
    {
        $quantity = max(0, (int) $request->input('quantity', 1));
        $this->carts->updateItem($request, $itemId, $quantity);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $itemId): RedirectResponse
    {
        $this->carts->removeItem($request, $itemId);

        return back()->with('success', 'Item removed.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $this->carts->clear($request);

        return back()->with('success', 'Cart cleared.');
    }
}
