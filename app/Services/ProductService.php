<?php

namespace App\Services;

use App\DTOs\ProductData;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(private readonly ProductRepositoryInterface $products) {}

    public function list(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->products->paginateActive($filters, $perPage);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->products->findBySlug($slug);
    }

    public function featured(int $limit = 8): Collection
    {
        return $this->products->featured($limit);
    }

    public function related(Product $product, int $limit = 4): Collection
    {
        return $this->products->relatedTo($product, $limit);
    }

    public function create(ProductData $data, ?UploadedFile $image = null): Product
    {
        $payload = $data->toArray();

        if ($image) {
            $payload['image'] = $image->store('products', 'public');
        }

        return $this->products->create($payload);
    }

    public function update(Product $product, ProductData $data, ?UploadedFile $image = null): Product
    {
        $payload = $data->toArray();

        if ($image) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $payload['image'] = $image->store('products', 'public');
        } else {
            unset($payload['image']);
        }

        return $this->products->update($product, $payload);
    }

    public function delete(Product $product): bool
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        return $this->products->delete($product);
    }
}
