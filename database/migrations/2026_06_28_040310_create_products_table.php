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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->decimal('price_tsh', 10, 2);
            $table->decimal('original_price_tsh', 10, 2)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('minimum_order_quantity')->default(1);
            $table->string('sku')->unique()->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('specifications')->nullable();
            $table->decimal('weight_kg', 8, 2)->nullable();
            $table->string('dimensions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('views_count')->default(0);
            $table->integer('sales_count')->default(0);
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('seller_id');
            $table->index('category_id');
            $table->index('slug');
            $table->index(['is_active', 'is_featured']);
            $table->index('price_tsh');
            $table->index('stock_quantity');
            $table->index('sku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
