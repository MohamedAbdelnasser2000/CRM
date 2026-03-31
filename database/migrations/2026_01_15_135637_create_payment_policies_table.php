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
        // 2026_01_15_100000_create_payment_policies_table.php
        Schema::create('payment_policies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_ar');
            $table->string('name_en');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            
            // نوع سياسة الدفع
            $table->enum('policy_type', ['full_payment', 'installment_plan', 'scholarship']);
            
            // للدفع الفوري: نسبة الدفعة الأولى
            $table->decimal('initial_payment_percent', 5, 2)->nullable(); // مثال: 100.00
            
            // للتقسيط: عدد الأقساط
            $table->integer('number_of_installments')->nullable();
            
            // للمنحة: نسبة الخصم
            $table->decimal('scholarship_percent', 5, 2)->nullable();
            $table->foreignId('scholarship_program_id')->nullable()->constrained()->nullOnDelete();
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_policies');
    }
};
