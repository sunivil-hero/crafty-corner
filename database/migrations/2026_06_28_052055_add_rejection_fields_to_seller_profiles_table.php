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
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('approved_by');
            $table->text('suspension_reason')->nullable()->after('rejection_reason');
            $table->timestamp('approved_at')->nullable()->after('suspension_reason');
            
            // Update approval_status to include suspended
            $table->dropColumn('approval_status');
        });
        
        // Add the updated enum column
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->enum('approval_status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending')->after('business_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropColumn(['rejection_reason', 'suspension_reason', 'approved_at']);
            $table->dropColumn('approval_status');
        });
        
        // Restore original enum
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
        });
    }
};
