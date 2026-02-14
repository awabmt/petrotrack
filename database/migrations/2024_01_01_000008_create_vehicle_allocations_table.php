<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount_total'); // total to distribute (piastres)
            $table->unsignedInteger('days'); // 6, 30, etc.
            $table->string('policy', 32)->default('carry_over'); // carry_over, use_it_or_lose_it
            $table->unsignedBigInteger('daily_cap')->nullable(); // max per day for carry_over
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamp('next_run_at')->nullable();
            $table->unsignedBigInteger('remaining_amount')->default(0); // for carry_over tracking
            $table->date('last_run_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_allocations');
    }
};
