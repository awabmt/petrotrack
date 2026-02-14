<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('slug')->unique();
            $table->unsignedInteger('duration_days'); // 30, 90, 365
            $table->unsignedBigInteger('price_sdg'); // in smallest unit (piastres)
            $table->unsignedInteger('vehicle_limit')->nullable(); // null = unlimited
            $table->unsignedInteger('user_limit')->nullable(); // for orgs
            $table->boolean('is_active')->default(true);
            $table->json('limits_metadata')->nullable(); // extra limits/config
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
