<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->foreignId('organization_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('station_id')->nullable()->after('organization_id')->constrained()->nullOnDelete();
            $table->string('locale', 5)->default('en')->after('remember_token');
            $table->boolean('is_active')->default(true)->after('locale');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['organization_id']);
            $table->dropForeign(['station_id']);
            $table->dropColumn(['name_ar', 'phone', 'organization_id', 'station_id', 'locale', 'is_active']);
        });
    }
};
