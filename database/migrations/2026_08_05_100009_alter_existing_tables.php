<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add shipping fields to orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_method_id')->nullable()->constrained()->onDelete('set null')->after('shipping_address');
            $table->string('tracking_number', 100)->nullable()->after('shipping_method_id');
            $table->string('delivery_status', 30)->default('pending')->after('tracking_number');
            // Extended order status (stored as string to avoid SQLite enum issues)
            $table->string('order_status_ext', 30)->nullable()->after('delivery_status');
            // Coupon fields
            $table->foreignId('coupon_id')->nullable()->constrained()->onDelete('set null')->after('order_status_ext');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('coupon_id');
        });

        // Add SEO fields to products
        Schema::table('products', function (Blueprint $table) {
            $table->string('meta_title', 200)->nullable()->after('is_featured');
            $table->string('meta_description', 300)->nullable()->after('meta_title');
            $table->integer('low_stock_threshold')->default(5)->after('stock');
        });

        // Add SEO fields to categories
        Schema::table('categories', function (Blueprint $table) {
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_description', 300)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_method_id']);
            $table->dropForeign(['coupon_id']);
            $table->dropColumn(['shipping_method_id','tracking_number','delivery_status','order_status_ext','coupon_id','discount_amount']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['meta_title','meta_description','low_stock_threshold']);
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['meta_title','meta_description']);
        });
    }
};
