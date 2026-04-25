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

        return view('admin.products.index', [
            'products' => $this->products->list($filters, 20),
            'categories' => $this->categories->all(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => $this->categories->all(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->products->create(
            ProductData::fromArray($request->validated()),
            $request->file('image')
        );

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $this->categories->all(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->products->update(
            $product,
            ProductData::fromArray($request->validated()),
            $request->file('image')
        );

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->products->delete($product);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
