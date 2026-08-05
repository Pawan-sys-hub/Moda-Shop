<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add shipping/coupon fields to orders (skip if already present)
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'shipping_method_id')) {
                $table->foreignId('shipping_method_id')->nullable()->constrained()->onDelete('set null')->after('shipping_address');
            }
            if (!Schema::hasColumn('orders', 'tracking_number')) {
                $table->string('tracking_number', 100)->nullable()->after('shipping_method_id');
            }
            if (!Schema::hasColumn('orders', 'delivery_status')) {
                $table->string('delivery_status', 30)->default('pending')->after('tracking_number');
            }
            if (!Schema::hasColumn('orders', 'order_status_ext')) {
                $table->string('order_status_ext', 30)->nullable()->after('delivery_status');
            }
            if (!Schema::hasColumn('orders', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->constrained()->onDelete('set null')->after('order_status_ext');
            }
            if (!Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('coupon_id');
            }
        });

        // Add SEO + stock threshold fields to products
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'meta_title')) {
                $table->string('meta_title', 200)->nullable()->after('is_featured');
            }
            if (!Schema::hasColumn('products', 'meta_description')) {
                $table->string('meta_description', 300)->nullable()->after('meta_title');
            }
            if (!Schema::hasColumn('products', 'low_stock_threshold')) {
                $table->integer('low_stock_threshold')->default(5)->after('stock');
            }
        });

        // Add SEO fields to categories
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'meta_title')) {
                $table->string('meta_title', 200)->nullable();
            }
            if (!Schema::hasColumn('categories', 'meta_description')) {
                $table->string('meta_description', 300)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = collect(['shipping_method_id','tracking_number','delivery_status','order_status_ext','coupon_id','discount_amount'])
                ->filter(fn($c) => Schema::hasColumn('orders', $c))->values()->all();
            if ($cols) $table->dropColumn($cols);
        });
        Schema::table('products', function (Blueprint $table) {
            $cols = collect(['meta_title','meta_description','low_stock_threshold'])
                ->filter(fn($c) => Schema::hasColumn('products', $c))->values()->all();
            if ($cols) $table->dropColumn($cols);
        });
        Schema::table('categories', function (Blueprint $table) {
            $cols = collect(['meta_title','meta_description'])
                ->filter(fn($c) => Schema::hasColumn('categories', $c))->values()->all();
            if ($cols) $table->dropColumn($cols);
        });
    }
};
