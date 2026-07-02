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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->onDelete('restrict');
            $table->string('transaction_reference')->unique();
            $table->enum('type', ['payment_received', 'commission_deducted', 'withdrawal', 'refund', 'adjustment', 'bonus']);
            $table->decimal('amount_tsh', 12, 2);
            $table->enum('direction', ['credit', 'debit']); // Credit increases balance, Debit decreases
            $table->decimal('balance_before_tsh', 15, 2);
            $table->decimal('balance_after_tsh', 15, 2);
            $table->text('description');
            $table->foreignId('related_order_id')->nullable()->constrained('orders')->onDelete('set null');
            $table->foreignId('related_payment_id')->nullable()->constrained('payments')->onDelete('set null');
            $table->json('metadata')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed'])->default('completed');
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('seller_id');
            $table->index('transaction_reference');
            $table->index('type');
            $table->index('status');
            $table->index('created_at');
            $table->index(['seller_id', 'created_at']);
            $table->index('related_order_id');
            $table->index('related_payment_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};