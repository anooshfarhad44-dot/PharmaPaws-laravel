<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    public function submit(User $user, Product $product, array $data): Review
    {
        return DB::transaction(function () use ($user, $product, $data) {
            $review = Review::updateOrCreate(
                ['product_id' => $product->id, 'user_id' => $user->id],
                [
                    'rating' => (int) $data['rating'],
                    'title' => $data['title'] ?? null,
                    'comment' => $data['comment'] ?? null,
                    'is_approved' => true,
                ]
            );

            $this->recalculateProductRating($product);

            return $review;
        });
    }

    public function delete(Review $review): void
    {
        $product = $review->product;
        $review->delete();
        if ($product) {
            $this->recalculateProductRating($product);
        }
    }

    protected function recalculateProductRating(Product $product): void
    {
        $approved = Review::where('product_id', $product->id)->where('is_approved', true);
        $count = (clone $approved)->count();
        $avg = $count > 0 ? (clone $approved)->avg('rating') : 0;

        $product->update([
            'reviews_count' => $count,
            'rating' => round((float) $avg, 2),
        ]);
    }
}
