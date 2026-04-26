<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\ProductData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $products,
        private readonly CategoryService $categories,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'sort']);

        if (auth()->user()->isChemist()) {
            $filters['user_id'] = auth()->id();
        }

        return view(auth()->user()->isAdmin() ? 'admin.products.index' : 'chemist.products.index', [
            'products' => $this->products->list($filters, 20),
            'categories' => $this->categories->all(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view(auth()->user()->isAdmin() ? 'admin.products.create' : 'chemist.products.create', [
            'categories' => $this->categories->all(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (auth()->user()->isChemist()) {
            $data['user_id'] = auth()->id();
        }

        $this->products->create(
            ProductData::fromArray($data),
            $request->file('image')
        );

        $route = auth()->user()->isAdmin() ? 'admin.products.index' : 'chemist.products.index';
        return redirect()->route($route)->with('success', 'Product created.');
    }

    public function edit(Product $product): View
    {
        if (auth()->user()->isChemist() && $product->user_id !== auth()->id()) {
            abort(403);
        }

        return view(auth()->user()->isAdmin() ? 'admin.products.edit' : 'chemist.products.edit', [
            'product' => $product,
            'categories' => $this->categories->all(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        if (auth()->user()->isChemist() && $product->user_id !== auth()->id()) {
            abort(403);
        }

        $this->products->update(
            $product,
            ProductData::fromArray($request->validated()),
            $request->file('image')
        );

        $route = auth()->user()->isAdmin() ? 'admin.products.index' : 'chemist.products.index';
        return redirect()->route($route)->with('success', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (auth()->user()->isChemist() && $product->user_id !== auth()->id()) {
            abort(403);
        }

        $this->products->delete($product);

        $route = auth()->user()->isAdmin() ? 'admin.products.index' : 'chemist.products.index';
        return redirect()->route($route)->with('success', 'Product deleted.');
    }
}
