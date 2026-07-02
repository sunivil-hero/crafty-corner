<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add is_approved field to comply with SRS requirement $FR3
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Make phone_number required for SRS compliance $FR2
            $table->string('phone_number')->nullable(false)->change();
            
            // Add is_approved field for SRS compliance $FR3
            $table->boolean('is_approved')->default(true)->after('role');
            
            // Index for performance
            $table->index(['role', 'is_approved']);
        });

        // Update existing sellers to be unapproved by default per $FR3
        \DB::table('users')->where('role', 'seller')->update(['is_approved' => false]);
        
        // Update existing buyers to be approved by default per $FR3
        \DB::table('users')->where('role', 'buyer')->update(['is_approved' => true]);
        
        // Admins are always approved
        \DB::table('users')->where('role', 'admin')->update(['is_approved' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'is_approved']);
            $table->dropColumn('is_approved');
            $table->string('phone_number')->nullable()->change();
        });
    }
};