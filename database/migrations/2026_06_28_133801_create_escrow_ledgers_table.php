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
        Schema::create('escrow_ledgers', function (Blueprint $table) {
            $table->id();
            
            // Foreign key relationships
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            
            // Financial amounts in Tanzanian Shillings
            $table->decimal('total_amount_tsh', 12, 2)->comment('Total item amount in TSH');
            $table->decimal('commission_held_tsh', 12, 2)->comment('Platform commission (10%) held in escrow');
            $table->decimal('vendor_amount_held_tsh', 12, 2)->comment('Vendor payout amount (90%) held in escrow');
            
            // Escrow status tracking
            $table->enum('status', ['held', 'released', 'refunded', 'disputed'])->default('held');
            
            // Release and refund timestamps
            $table->timestamp('released_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            
            // Optional notes for tracking
            $table->text('notes')->nullable();
            
            // Soft deletes for audit trail
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['seller_id', 'status']);
            $table->index(['order_item_id', 'status']);
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escrow_ledgers');
    }
};
