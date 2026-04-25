<?php

namespace App\DTOs;

class ProductData
{
    public function __construct(
        public readonly int $categoryId,
        public readonly string $name,
        public readonly ?string $brand,
        public readonly ?string $shortDescription,
        public readonly ?string $description,
        public readonly float $price,
        public readonly ?float $comparePrice,
        public readonly int $stock,
        public readonly bool $isActive,
        public readonly bool $isFeatured,
        public readonly bool $requiresPrescription,
        public readonly ?string $dosage,
        public readonly ?string $weight,
        public readonly ?string $image = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: (int) $data['category_id'],
            name: $data['name'],
            brand: $data['brand'] ?? null,
            shortDescription: $data['short_description'] ?? null,
            description: $data['description'] ?? null,
            price: (float) $data['price'],
            comparePrice: isset($data['compare_price']) ? (float) $data['compare_price'] : null,
            stock: (int) ($data['stock'] ?? 0),
            isActive: (bool) ($data['is_active'] ?? true),
            isFeatured: (bool) ($data['is_featured'] ?? false),
            requiresPrescription: (bool) ($data['requires_prescription'] ?? false),
            dosage: $data['dosage'] ?? null,
            weight: $data['weight'] ?? null,
            image: $data['image'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'brand' => $this->brand,
            'short_description' => $this->shortDescription,
            'description' => $this->description,
            'price' => $this->price,
            'compare_price' => $this->comparePrice,
            'stock' => $this->stock,
            'is_active' => $this->isActive,
            'is_featured' => $this->isFeatured,
            'requires_prescription' => $this->requiresPrescription,
            'dosage' => $this->dosage,
            'weight' => $this->weight,
            'image' => $this->image,
        ];
    }
}
