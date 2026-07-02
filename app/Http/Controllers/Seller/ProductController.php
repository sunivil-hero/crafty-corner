<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of seller's products
     */
    public function index(): View
    {
        $sellerId = auth()->id();
        
        $products = Product::where('seller_id', $sellerId)
            ->with(['category', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('seller.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();
        
        return view('seller.products.create', compact('categories'));
    }

    /**
     * Store a newly created product (FR4)
     * Automatically assign seller_id to auth()->id() (NFR17)
     * All prices explicitly in Tanzanian Shillings (FR13)
     */
    public function store(Request $request): RedirectResponse
    {
        $sellerId = auth()->id();
        
        // Validation Rules (FR4, FR6, FR13)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'required|exists:categories,id',
            'price_tsh' => 'required|numeric|min:1000|max:10000000', // FR13: Explicit Tsh pricing
            'stock_quantity' => 'required|integer|min:0|max:10000', // FR6: Stock management - correct field name
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'weight_kg' => 'nullable|numeric|min:0.1|max:1000',
            'dimensions' => 'nullable|string|max:100',
            'materials' => 'nullable|string|max:500',
            'care_instructions' => 'nullable|string|max:1000',
            'is_featured' => 'boolean'
        ], [
            'price_tsh.required' => 'Product price in Tanzanian Shillings is required.',
            'price_tsh.min' => 'Minimum price is 1,000 Tsh.',
            'stock_quantity.required' => 'Stock quantity is required.',
            'images.required' => 'At least one product image is required.',
            'images.*.image' => 'All files must be valid images.',
            'images.*.max' => 'Each image must be less than 2MB.'
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Prepare product data with correct field names
        $productData = [
            'seller_id' => $sellerId, // NFR17: Force seller_id to authenticated user
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'short_description' => substr(strip_tags($validated['description']), 0, 200),
            'price_tsh' => $validated['price_tsh'],
            'stock_quantity' => $validated['stock_quantity'], // Correct field name
            'weight_kg' => $validated['weight_kg'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'is_active' => true, // Ensure products are immediately visible
            'is_featured' => $request->boolean('is_featured', false),
            'views_count' => 0,
            'sales_count' => 0,
            'average_rating' => 0,
            'reviews_count' => 0
        ];

        // Add materials and care instructions to specifications JSON
        $specifications = [];
        if ($validated['materials'] ?? null) {
            $specifications['materials'] = $validated['materials'];
        }
        if ($validated['care_instructions'] ?? null) {
            $specifications['care_instructions'] = $validated['care_instructions'];
        }
        if (!empty($specifications)) {
            $productData['specifications'] = $specifications;
        }
        
        // Create the product
        $product = Product::create($productData);
        
        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $filename = $product->id . '_' . ($index + 1) . '_' . time() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('products', $filename, 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $path,
                    'alt_text' => $product->name . ' - Image ' . ($index + 1),
                    'is_primary' => $index === 0, // First image is primary
                    'sort_order' => $index + 1
                ]);
            }
        }
        
        return redirect()->route('seller.products.index')
            ->with('success', 'Product "' . $product->name . '" created successfully and is now visible on the marketplace! Price: ' . number_format($product->price_tsh) . ' Tsh');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product): View
    {
        // Verify product belongs to authenticated seller
        if ($product->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access to product.');
        }
        
        $product->load(['category', 'images', 'reviews.buyer']);
        
        return view('seller.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product): View
    {
        // Verify product belongs to authenticated seller
        if ($product->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access to product.');
        }
        
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $product->load('images');
        
        return view('seller.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        // Verify product belongs to authenticated seller
        if ($product->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access to product.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'required|exists:categories,id',
            'price_tsh' => 'required|numeric|min:1000|max:10000000',
            'stock_quantity' => 'required|integer|min:0|max:10000', // Correct field name
            'weight_kg' => 'nullable|numeric|min:0.1|max:1000',
            'dimensions' => 'nullable|string|max:100',
            'materials' => 'nullable|string|max:500',
            'care_instructions' => 'nullable|string|max:1000',
            'is_featured' => 'boolean'
        ]);
        
        // Generate unique slug if name changed
        if ($validated['name'] !== $product->name) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Update short description
        $validated['short_description'] = substr(strip_tags($validated['description']), 0, 200);
        
        // Handle specifications
        $specifications = [];
        if ($validated['materials'] ?? null) {
            $specifications['materials'] = $validated['materials'];
        }
        if ($validated['care_instructions'] ?? null) {
            $specifications['care_instructions'] = $validated['care_instructions'];
        }
        if (!empty($specifications)) {
            $validated['specifications'] = $specifications;
        }

        // Remove fields that shouldn't be mass assigned
        unset($validated['materials'], $validated['care_instructions']);
        
        $validated['is_featured'] = $request->boolean('is_featured', false);
        
        $product->update($validated);
        
        return redirect()->route('seller.products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Verify product belongs to authenticated seller
        if ($product->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access to product.');
        }
        
        // Delete associated images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_url);
            $image->delete();
        }
        
        $productName = $product->name;
        $product->delete();
        
        return redirect()->route('seller.products.index')
            ->with('success', 'Product "' . $productName . '" deleted successfully!');
    }
}