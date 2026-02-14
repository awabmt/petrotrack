<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('plate', 32);
            $table->string('type', 64)->nullable(); // car, truck, etc.
            $table->string('qr_token', 64)->unique();
            $table->string('pin_hash');
            $table->string('status', 32)->default('active'); // active, suspended, locked (PIN lock)
            $table->unsignedBigInteger('daily_limit')->nullable(); // piastres, null = no limit
            $table->unsignedBigInteger('monthly_limit')->nullable();
            $table->unsignedBigInteger('per_transaction_limit')->nullable();
            $table->timestamp('pin_locked_until')->nullable();
            $table->unsignedTinyInteger('pin_failed_attempts')->default(0);
            $table->timestamps();
        });
        Schema::table('vehicles', function (Blueprint $table) {
            $table->unique(['organization_id', 'plate']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
