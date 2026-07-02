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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('restrict');
            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            $table->foreignId('seller_id')->constrained('users')->onDelete('restrict');
            $table->string('product_name'); // Store product name at time of order
            $table->text('product_description')->nullable(); // Store description at time of order
            $table->string('product_sku')->nullable(); // Store SKU at time of order
            $table->integer('quantity');
            $table->decimal('unit_price_tsh', 10, 2);
            $table->decimal('subtotal_tsh', 12, 2);
            $table->json('product_snapshot')->nullable(); // Store complete product data at time of order
            $table->timestamps();
            
            // Indexes
            $table->index('order_id');
            $table->index('product_id');
            $table->index('seller_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
