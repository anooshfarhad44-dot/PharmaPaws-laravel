<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $products) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'category', 'type', 'min_price', 'max_price', 'sort', 'in_stock']);
        $perPage = min((int) $request->query('per_page', 12), 50);

        $products = $this->products->list($filters, $perPage);

        return ProductResource::collection($products)->response();
    }

    public function show(string $slug): JsonResponse
    {
        $product = $this->products->findBySlug($slug);
        abort_unless($product && $product->is_active, 404);

        return (new ProductResource($product))->response();
    }

    public function featured(): JsonResponse
    {
        return ProductResource::collection($this->products->featured(8))->response();
    }
}
