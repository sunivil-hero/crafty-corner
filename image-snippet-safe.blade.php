{{-- Safe image tag snippet for resources/views/index.blade.php --}}
{{-- This handles the exact path flow: storeAs('products', $filename, 'public') -> 'products/filename.jpg' -> asset('storage/' . $path) --}}

@if($product->images && $product->images->count() > 0 && $product->images->first()->image_url)
    <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
         class="card-img-top" 
         alt="{{ $product->name }}"
         onerror="this.src='{{ asset('images/default-product.svg') }}'">
@else
    <img src="{{ asset('images/default-product.svg') }}" 
         class="card-img-top" 
         alt="{{ $product->name }} - Default Image">
@endif

{{-- Alternative with primary image preference --}}
@php
    $primaryImage = $product->images->where('is_primary', true)->first();
    $imageToUse = $primaryImage ?: $product->images->first();
@endphp

@if($imageToUse && $imageToUse->image_url)
    <img src="{{ asset('storage/' . $imageToUse->image_url) }}" 
         class="card-img-top" 
         alt="{{ $product->name }}"
         onerror="this.src='{{ asset('images/default-product.svg') }}'">
@else
    <img src="{{ asset('images/default-product.svg') }}" 
         class="card-img-top" 
         alt="{{ $product->name }} - Default Image">
@endif