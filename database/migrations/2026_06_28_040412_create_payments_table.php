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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('restrict');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('seller_id')->constrained('users')->onDelete('restrict');
            $table->enum('payment_method', ['mobile_money', 'bank_transfer', 'card', 'cash_on_delivery']);
            $table->string('transaction_reference')->unique();
            $table->string('external_reference')->nullable(); // Gateway transaction ID
            $table->decimal('amount_paid_tsh', 12, 2);
            $table->decimal('commission_tsh', 10, 2);
            $table->decimal('seller_amount_tsh', 12, 2);
            $table->decimal('platform_fee_tsh', 8, 2)->default(0);
            $table->enum('payment_status', ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->enum('escrow_status', ['held', 'released', 'refunded'])->default('held');
            $table->text('payment_details')->nullable(); // JSON or serialized payment gateway response
            $table->text('failure_reason')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('order_id');
            $table->index('buyer_id');
            $table->index('seller_id');
            $table->index('transaction_reference');
            $table->index('external_reference');
            $table->index('payment_status');
            $table->index('escrow_status');
            $table->index('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
