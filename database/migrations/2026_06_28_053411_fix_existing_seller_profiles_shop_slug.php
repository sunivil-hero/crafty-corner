<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix existing seller profiles that don't have shop_slug
        DB::table('seller_profiles')
            ->whereNull('shop_slug')
            ->orWhere('shop_slug', '')
            ->get()
            ->each(function ($profile) {
                $shopSlug = Str::slug($profile->shop_name) . '-' . $profile->user_id;
                DB::table('seller_profiles')
                    ->where('id', $profile->id)
                    ->update(['shop_slug' => $shopSlug]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed for data fix
    }
};
