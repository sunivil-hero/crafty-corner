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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->onDelete('restrict');
            $table->foreignId('seller_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('buyer_id')->nullable()->constrained('users')->onDelete('restrict');
            $table->string('transaction_reference')->unique();
            $table->enum('transaction_type', ['payment', 'commission', 'refund', 'withdrawal', 'deposit', 'fee']);
            $table->decimal('amount_tsh', 12, 2);
            $table->enum('direction', ['credit', 'debit']); // Credit increases balance, Debit decreases
            $table->decimal('balance_before_tsh', 15, 2)->nullable();
            $table->decimal('balance_after_tsh', 15, 2)->nullable();
            $table->text('description');
            $table->json('metadata')->nullable(); // Additional transaction details
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed'])->default('completed');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('payment_id');
            $table->index('seller_id');
            $table->index('buyer_id');
            $table->index('transaction_reference');
            $table->index('transaction_type');
            $table->index('status');
            $table->index('created_at');
            $table->index(['seller_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
