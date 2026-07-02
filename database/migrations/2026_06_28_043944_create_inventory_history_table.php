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
        Schema::create('inventory_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['initial_stock', 'stock_added', 'sale', 'return', 'adjustment', 'damaged', 'expired']);
            $table->integer('quantity_before');
            $table->integer('quantity_change'); // Positive for additions, negative for reductions
            $table->integer('quantity_after');
            $table->text('reason')->nullable();
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('changed_by')->constrained('users')->onDelete('restrict');
            $table->json('metadata')->nullable(); // Additional data like batch numbers, etc.
            $table->timestamps();
            
            // Indexes
            $table->index('product_id');
            $table->index('type');
            $table->index('order_id');
            $table->index('changed_by');
            $table->index('created_at');
            $table->index(['product_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_history');
    }
};