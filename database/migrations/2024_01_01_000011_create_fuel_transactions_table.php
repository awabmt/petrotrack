<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->foreignId('attendant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount'); // SDG piastres
            $table->decimal('liters', 12, 4)->nullable();
            $table->unsignedBigInteger('price_per_liter')->nullable(); // piastres
            $table->string('status', 32)->default('completed'); // completed, refunded, disputed
            $table->string('idempotency_key', 64)->nullable();
            $table->timestamps();
        });
        Schema::table('fuel_transactions', function (Blueprint $table) {
            $table->unique(['station_id', 'idempotency_key'], 'fuel_transactions_idempotency_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_transactions');
    }
};
