<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary()->default(1);
            $table->string('banner_image', 255)->nullable();
            $table->string('banner_title', 150)->default('New Season. New You.');
            $table->string('banner_subtitle', 255)->default('Shop the latest in Men, Women & Accessories.');
            $table->decimal('site_discount_percent', 5, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
