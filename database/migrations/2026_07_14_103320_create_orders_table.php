<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('transaction_uuid', 100)->unique()->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->string('shipping_name', 100)->nullable();
            $table->string('shipping_email', 150)->nullable();
            $table->string('shipping_phone', 20)->nullable();
            $table->string('shipping_address', 255)->nullable();
            $table->enum('payment_method', ['esewa', 'cod'])->default('cod');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('order_status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
