<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('brand', 64)->nullable()->after('type');
            $table->string('model', 64)->nullable()->after('brand');
            $table->string('fuel_type', 32)->nullable()->after('model'); // diesel, petrol
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['brand', 'model', 'fuel_type']);
        });
    }
};
