<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->string('wallet_type', 32); // main, vehicle, station
            $table->string('currency', 3)->default('SDG');
            $table->unsignedBigInteger('balance')->default(0); // smallest unit (piastres)
            $table->morphs('walletable'); // Organization (main), Vehicle (vehicle), Station (station)
            $table->timestamps();
        });
        Schema::table('wallets', function (Blueprint $table) {
            $table->unique(['walletable_type', 'walletable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
