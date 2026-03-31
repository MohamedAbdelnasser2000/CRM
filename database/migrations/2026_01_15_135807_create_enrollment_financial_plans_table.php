<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */ 
    public function up(): void
    {
        Schema::create('enrollment_financial_plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // 👇 تغيير هنا: استخدام foreignId() بدل uuid()
            $table->foreignId('enrollment_id');
            $table->foreign('enrollment_id')
                ->references('id')
                ->on('enrollments')
                ->cascadeOnDelete();

            $table->uuid('assessment_id')->nullable();
            $table->foreign('assessment_id')
                ->references('id')
                ->on('financial_assessments')
                ->nullOnDelete();

            $table->uuid('policy_id');
            $table->foreign('policy_id')
                ->references('id')
                ->on('payment_policies')
                ->cascadeOnDelete();

            $table->decimal('total_amount_after_discount', 10, 2);
            $table->enum('plan_type', ['full_payment', 'installment_plan', 'scholarship']);
            
            $table->timestamps();
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_financial_plans');
    }
};
