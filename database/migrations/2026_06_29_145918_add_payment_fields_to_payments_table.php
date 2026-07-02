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
        Schema::table('payments', function (Blueprint $table) {
            // Add missing fields from PaymentController
            $table->string('payment_provider')->nullable()->after('payment_method');
            $table->string('reference_number')->nullable()->after('external_reference');
            $table->decimal('amount_tsh', 12, 2)->nullable()->after('reference_number');
            $table->decimal('fee_tsh', 8, 2)->default(0)->after('platform_fee_tsh');
            $table->string('phone_number', 15)->nullable()->after('payment_details');
            $table->string('bank_name', 100)->nullable()->after('phone_number');
            $table->text('notes')->nullable()->after('bank_name');
            $table->text('admin_notes')->nullable()->after('notes');
            $table->timestamp('confirmed_at')->nullable()->after('processed_at');
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->onDelete('set null')->after('confirmed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'payment_provider',
                'reference_number', 
                'amount_tsh',
                'fee_tsh',
                'phone_number',
                'bank_name',
                'notes',
                'admin_notes',
                'confirmed_at',
                'confirmed_by'
            ]);
        });
    }
};
