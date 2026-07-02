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
        Schema::table('transactions', function (Blueprint $table) {
            // Add missing columns for admin dashboard functionality
            $table->decimal('commission_tsh', 12, 2)->default(0)->after('amount_tsh');
            $table->decimal('net_amount_tsh', 12, 2)->nullable()->after('commission_tsh');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('restrict')->after('buyer_id');
            $table->string('reference_number')->nullable()->unique()->after('transaction_reference');
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed', 'escrow'])->default('completed')->change();
            
            // Add indexes for better performance
            $table->index('order_id');
            $table->index('reference_number');
            $table->index(['transaction_type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['commission_tsh', 'net_amount_tsh', 'order_id', 'reference_number']);
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed'])->default('completed')->change();
        });
    }
};