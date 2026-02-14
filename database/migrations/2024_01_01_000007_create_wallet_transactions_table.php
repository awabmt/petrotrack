<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->string('type', 32); // credit, debit, transfer_in, transfer_out, fueling, allocation, settlement, refund, adjustment
            $table->unsignedBigInteger('amount'); // always positive; debit = negative effect on balance
            $table->string('direction', 8); // credit, debit
            $table->unsignedBigInteger('balance_after')->nullable();
            $table->string('reference_type', 64)->nullable(); // FuelTransaction, Deposit, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->json('metadata')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->index(['wallet_id', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
