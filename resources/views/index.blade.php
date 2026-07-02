@extends('layouts.app')

@section('title', 'CraftyCorner - Authentic Tanzanian Crafts & Handmade Products')

@section('content')
<!-- Homepage product loop with correct image_url mapping -->
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1>Featured Products</h1>
        </div>
    </div>
    
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card">
                    @if($product->images && $product->images->count() > 0)
                        @php
                            // Get primary image or first image
                            $primaryImage = $product->images->where('is_primary', true)->first();
                            $imageToUse = $primaryImage ?: $product->images->first();
                            $imagePath = $imageToUse->image_url;
                            
                            // Ensure we don't duplicate directory prefixes
                            // The storeAs returns 'products/filename.jpg', so we use it directly
                            $fullImageUrl = asset('storage/' . $imagePath);
                        @endphp
                        
                        <img src="{{ $fullImageUrl }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }}"
                             onerror="this.src='{{ asset('images/default-product.svg') }}'">
                    @else
                        <!-- Fallback for products with no images -->
                        <img src="{{ asset('images/default-product.svg') }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }} - Default Image">
                    @endif
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                        <p class="price">{{ number_format($product->price_tsh, 0) }} Tsh</p>
                        <a href="{{ route('product.details', $product->id) }}" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection