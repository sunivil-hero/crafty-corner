<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('rating')->unsigned(); // 1-5 stars
            $table->string('title')->nullable();
            $table->text('review_text')->nullable();
            $table->json('images')->nullable(); // Array of image URLs
            $table->boolean('is_verified_purchase')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('helpful_votes')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('buyer_id');
            $table->index('product_id');
            $table->index('order_id');
            $table->index('rating');
            $table->index('is_verified_purchase');
            $table->index('is_approved');
            $table->index('created_at');
            
            // Unique constraint to prevent multiple reviews from same buyer for same product
            $table->unique(['buyer_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
