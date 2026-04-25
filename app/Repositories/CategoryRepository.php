<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function all(): Collection
    {
        return Category::orderBy('sort_order')->orderBy('name')->get();
    }

    public function active(): Collection
    {
        return Cache::remember('categories.active', now()->addMinutes(15), function () {
            return Category::active()->orderBy('sort_order')->orderBy('name')->get();
        });
    }

    public function byType(string $type): Collection
    {
        return Category::active()->where('type', $type)->orderBy('sort_order')->get();
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)->first();
    }

    public function create(array $data): Category
    {
        Cache::forget('categories.active');
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        Cache::forget('categories.active');
        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        Cache::forget('categories.active');
        return (bool) $category->delete();
    }
}
