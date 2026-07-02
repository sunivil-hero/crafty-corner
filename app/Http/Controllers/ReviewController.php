<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    /**
     * Store a new review
     */
    public function store(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to post a review'
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'title' => 'nullable|string|max:100',
            'review_text' => 'nullable|string|max:2000'
        ]);

        $productId = $request->product_id;
        $userId = Auth::id();

        // Check if user has already reviewed this product
        $existingReview = Review::where('product_id', $productId)
            ->where('buyer_id', $userId)
            ->first();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this product'
            ], 400);
        }

        // Check if this is a verified purchase (optional - can review without purchase)
        $hasOrderedProduct = OrderItem::whereHas('order', function($query) use ($userId) {
                $query->where('buyer_id', $userId)
                      ->where('payment_status', 'paid');
            })
            ->where('product_id', $productId)
            ->exists();

        $review = Review::create([
            'buyer_id' => $userId,
            'product_id' => $productId,
            'rating' => $request->rating,
            'title' => $request->title,
            'review_text' => $request->review_text,
            'is_verified_purchase' => $hasOrderedProduct,
            'is_approved' => true, // Auto-approve reviews for now
            'approved_at' => now(),
            'helpful_votes' => 0
        ]);

        // Update product's average rating and review count
        $this->updateProductRating($productId);

        // Load the review with buyer relationship
        $review->load('buyer');

        return response()->json([
            'success' => true,
            'message' => 'Review posted successfully!',
            'review' => [
                'id' => $review->id,
                'buyer_name' => $review->buyer->full_name,
                'rating' => $review->rating,
                'title' => $review->title,
                'review_text' => $review->review_text,
                'is_verified_purchase' => $review->is_verified_purchase,
                'created_at' => $review->created_at->diffForHumans()
            ]
        ]);
    }

    /**
     * Get reviews for a product
     */
    public function getReviews(Request $request, $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);
        
        $reviews = Review::with('buyer')
            ->where('product_id', $productId)
            ->approved()
            ->latest()
            ->paginate(10);

        $reviewsData = $reviews->map(function($review) {
            return [
                'id' => $review->id,
                'buyer_name' => $review->buyer->full_name,
                'rating' => $review->rating,
                'title' => $review->title,
                'review_text' => $review->review_text,
                'is_verified_purchase' => $review->is_verified_purchase,
                'created_at' => $review->created_at->diffForHumans(),
                'helpful_votes' => $review->helpful_votes
            ];
        });

        // Get rating distribution
        $ratingDistribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $count = Review::where('product_id', $productId)
                ->approved()
                ->where('rating', $i)
                ->count();
            $ratingDistribution[$i] = $count;
        }

        return response()->json([
            'success' => true,
            'reviews' => $reviewsData,
            'rating_distribution' => $ratingDistribution,
            'average_rating' => $product->average_rating,
            'total_reviews' => $product->reviews_count,
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'total' => $reviews->total()
            ]
        ]);
    }

    /**
     * Update product's average rating and review count
     */
    private function updateProductRating($productId)
    {
        $product = Product::findOrFail($productId);
        
        $reviews = Review::where('product_id', $productId)
            ->approved()
            ->get();
        
        $reviewsCount = $reviews->count();
        $averageRating = $reviewsCount > 0 ? $reviews->avg('rating') : 0;
        
        $product->update([
            'average_rating' => round($averageRating, 1),
            'reviews_count' => $reviewsCount
        ]);
    }

    /**
     * Check if user can review a product
     */
    public function canReview($productId): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'can_review' => false,
                'message' => 'Please login to review products'
            ]);
        }

        $userId = Auth::id();
        
        // Check if already reviewed
        $hasReviewed = Review::where('product_id', $productId)
            ->where('buyer_id', $userId)
            ->exists();

        if ($hasReviewed) {
            return response()->json([
                'can_review' => false,
                'message' => 'You have already reviewed this product'
            ]);
        }

        // Check if user has purchased this product
        $hasPurchased = OrderItem::whereHas('order', function($query) use ($userId) {
                $query->where('buyer_id', $userId)
                      ->where('payment_status', 'paid');
            })
            ->where('product_id', $productId)
            ->exists();

        return response()->json([
            'can_review' => true,
            'has_purchased' => $hasPurchased,
            'message' => $hasPurchased ? 'You can review this product' : 'You can review this product (non-verified purchase)'
        ]);
    }
}