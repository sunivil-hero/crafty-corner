<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    /**
     * Display the marketplace homepage with featured products
     */
    public function index(): View
    {
        // Fetch latest products with eager loaded relations for homepage display
        // Ensures newly created products appear immediately
        $products = Product::with(['images', 'seller.sellerProfile', 'category'])
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0) // Only show products in stock
            ->latest('created_at') // Show newest products first
            ->limit(12) // Limit to 12 featured products for homepage
            ->get();

        // Fetch active categories for navigation
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Fetch featured artisans from database
        $featuredArtisans = \App\Models\FeaturedArtisan::active()
            ->ordered()
            ->limit(4)
            ->get();

        return view('frontend.home', compact('products', 'categories', 'featuredArtisans'));
    }

    /**
     * Display all products with filtering and pagination
     */
    public function products(Request $request): View
    {
        $query = Product::with(['images', 'seller.sellerProfile', 'category'])
            ->where('is_active', true); // Show all active products, regardless of stock

        // Filter by category if specified
        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category)
                  ->where('is_active', true);
            });
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('short_description', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('seller.sellerProfile', function($subQ) use ($searchTerm) {
                      $subQ->where('shop_name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Sort products
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price_tsh', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_tsh', 'desc');
                break;
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            case 'rating':
                $query->orderBy('average_rating', 'desc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')
                      ->orderBy('created_at', 'desc');
                break;
            default: // 'latest'
                $query->latest('created_at');
        }

        $products = $query->paginate(24);

        // Fetch active categories for filtering
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.products', compact('products', 'categories'));
    }

    /**
     * Display a single product with details
     */
    public function productDetails($id): View
    {
        $product = Product::with([
            'images',
            'seller.sellerProfile',
            'category',
            'reviews.buyer',
            'comments.user'
        ])
        ->where('is_active', true)
        ->findOrFail($id);

        // Increment view count
        $product->increment('views_count');

        // Get related products from same category
        $relatedProducts = Product::with(['images', 'seller'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->limit(4)
            ->get();

        return view('frontend.product-details', compact('product', 'relatedProducts'));
    }

    /**
     * API endpoint to get product data for checkout (JSON response)
     */
    public function getProductData($id)
    {
        $product = Product::with([
            'seller.sellerProfile',
            'category',
            'images'
        ])
        ->where('is_active', true)
        ->where('id', $id)
        ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'id' => $product->id,
            'name' => $product->name,
            'short_description' => $product->short_description,
            'price_tsh' => $product->price_tsh,
            'original_price_tsh' => $product->original_price_tsh,
            'stock_quantity' => $product->stock_quantity,
            'sku' => $product->sku,
            'seller_id' => $product->seller_id,
            'category_id' => $product->category_id,
            'average_rating' => $product->average_rating,
            'reviews_count' => $product->reviews_count,
            'seller' => [
                'id' => $product->seller->id,
                'full_name' => $product->seller->full_name,
                'seller_profile' => $product->seller->sellerProfile ? [
                    'shop_name' => $product->seller->sellerProfile->shop_name,
                    'location' => $product->seller->sellerProfile->location,
                    'phone_number' => $product->seller->sellerProfile->phone_number
                ] : null
            ],
            'category' => $product->category ? [
                'id' => $product->category->id,
                'name' => $product->category->name,
                'slug' => $product->category->slug
            ] : null,
            'image_url' => $product->getImageUrl(),
            'has_discount' => $product->hasDiscount(),
            'discount_percentage' => $product->getDiscountPercentage()
        ]);
    }
}