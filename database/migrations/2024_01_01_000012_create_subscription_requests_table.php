<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_requests', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 32)->unique(); // PT-YYYY-XXXXXX
            $table->foreignId('subscription_plan_id')->constrained()->cascadeOnDelete();
            $table->string('requester_type', 32); // individual, company, government
            $table->string('requester_name');
            $table->string('requester_name_ar')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_name_ar')->nullable();
            $table->unsignedBigInteger('amount_paid_sdg')->nullable();
            $table->string('bank_reference')->nullable();
            $table->string('proof_path')->nullable(); // private storage path
            $table->text('transfer_notes')->nullable();
            $table->string('status', 32)->default('pending'); // pending, approved, rejected
            $table->text('rejection_reason')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete(); // set when approved
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_requests');
    }
};
