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
        // Add missing columns to existing tables
        
        // Add shipping method reference to orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_method_id')->nullable()->after('delivery_fee_tsh')->constrained('shipping_methods')->onDelete('set null');
            $table->foreignId('delivery_address_id')->nullable()->after('shipping_method_id')->constrained('delivery_addresses')->onDelete('set null');
            $table->string('tracking_number')->nullable()->after('delivery_address_id');
            $table->foreignId('coupon_id')->nullable()->after('commission_tsh')->constrained('coupons')->onDelete('set null');
            $table->decimal('coupon_discount_tsh', 10, 2)->default(0)->after('coupon_id');
            
            // Add indexes
            $table->index('shipping_method_id');
            $table->index('delivery_address_id');
            $table->index('tracking_number');
            $table->index('coupon_id');
        });

        // Add coupon usage tracking
        Schema::create('coupon_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->decimal('discount_amount_tsh', 10, 2);
            $table->timestamps();
            
            // Indexes
            $table->index('coupon_id');
            $table->index('user_id');
            $table->index('order_id');
            $table->index(['coupon_id', 'user_id']);
        });

        // Add better indexes for performance
        Schema::table('products', function (Blueprint $table) {
            // Add full-text search index for name and description
            $table->fullText(['name', 'description'], 'products_fulltext_search');
            
            // Add composite indexes for common query patterns
            $table->index(['seller_id', 'is_active', 'created_at'], 'products_seller_active_date');
            $table->index(['category_id', 'is_active', 'is_featured'], 'products_category_active_featured');
            $table->index(['is_active', 'price_tsh'], 'products_active_price');
            $table->index(['is_active', 'average_rating'], 'products_active_rating');
            $table->index(['is_active', 'sales_count'], 'products_active_sales');
        });

        Schema::table('orders', function (Blueprint $table) {
            // Add composite indexes for reporting and queries
            $table->index(['seller_id', 'order_status', 'created_at'], 'orders_seller_status_date');
            $table->index(['buyer_id', 'order_status', 'created_at'], 'orders_buyer_status_date');
            $table->index(['payment_status', 'delivery_status'], 'orders_payment_delivery_status');
        });

        Schema::table('payments', function (Blueprint $table) {
            // Add composite indexes for financial reporting
            $table->index(['seller_id', 'payment_status', 'created_at'], 'payments_seller_status_date');
            $table->index(['escrow_status', 'created_at'], 'payments_escrow_date');
        });

        Schema::table('transactions', function (Blueprint $table) {
            // Add composite indexes for financial queries
            $table->index(['seller_id', 'transaction_type', 'created_at'], 'transactions_seller_type_date');
            $table->index(['payment_id', 'status'], 'transactions_payment_status');
        });

        Schema::table('reviews', function (Blueprint $table) {
            // Add composite indexes for product reviews
            $table->index(['product_id', 'is_approved', 'created_at'], 'reviews_product_approved_date');
            $table->index(['buyer_id', 'created_at'], 'reviews_buyer_date');
        });

        // Fix shopping cart unique constraint
        Schema::table('shopping_carts', function (Blueprint $table) {
            $table->dropUnique(['buyer_id', 'status']);
        });
        
        // Add proper unique constraint for active carts only
        Schema::table('shopping_carts', function (Blueprint $table) {
            $table->unique(['buyer_id'], 'shopping_carts_buyer_unique');
        });

        // Add performance indexes for notifications
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['recipient_id', 'is_read', 'created_at'], 'notifications_recipient_read_date');
            $table->index(['type', 'created_at'], 'notifications_type_date');
        });

        // Add performance indexes for delivery addresses
        Schema::table('delivery_addresses', function (Blueprint $table) {
            $table->index(['user_id', 'is_default'], 'delivery_addresses_user_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove added columns and indexes
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_method_id']);
            $table->dropForeign(['delivery_address_id']);
            $table->dropForeign(['coupon_id']);
            $table->dropColumn(['shipping_method_id', 'delivery_address_id', 'tracking_number', 'coupon_id', 'coupon_discount_tsh']);
        });

        Schema::dropIfExists('coupon_usage');

        // Remove full-text and composite indexes
        Schema::table('products', function (Blueprint $table) {
            $table->dropFullText('products_fulltext_search');
            $table->dropIndex('products_seller_active_date');
            $table->dropIndex('products_category_active_featured');
            $table->dropIndex('products_active_price');
            $table->dropIndex('products_active_rating');
            $table->dropIndex('products_active_sales');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_seller_status_date');
            $table->dropIndex('orders_buyer_status_date');
            $table->dropIndex('orders_payment_delivery_status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_seller_status_date');
            $table->dropIndex('payments_escrow_date');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_seller_type_date');
            $table->dropIndex('transactions_payment_status');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex('reviews_product_approved_date');
            $table->dropIndex('reviews_buyer_date');
        });

        Schema::table('shopping_carts', function (Blueprint $table) {
            $table->dropUnique('shopping_carts_buyer_unique');
            $table->unique(['buyer_id', 'status']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_recipient_read_date');
            $table->dropIndex('notifications_type_date');
        });

        Schema::table('delivery_addresses', function (Blueprint $table) {
            $table->dropIndex('delivery_addresses_user_default');
        });
    }
};