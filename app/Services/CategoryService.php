<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(private readonly CategoryRepositoryInterface $categories) {}

    public function all(): Collection
    {
        return $this->categories->all();
    }

    public function active(): Collection
    {
        return $this->categories->active();
    }

    public function byType(string $type): Collection
    {
        return $this->categories->byType($type);
    }

    public function create(array $data): Category
    {
        return $this->categories->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        return $this->categories->update($category, $data);
    }

    public function delete(Category $category): bool
    {
        return $this->categories->delete($category);
    }
}
