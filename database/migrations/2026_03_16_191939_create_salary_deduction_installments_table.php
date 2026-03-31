<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_deduction_installments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('deduction_id');
            $table->foreign('deduction_id')
                  ->references('id')
                  ->on('salary_deductions')
                  ->cascadeOnDelete();
            
            $table->unsignedTinyInteger('installment_number'); // رقم القسط (1، 2، 3...)
            $table->decimal('amount', 15, 2); // قيمة القسط
            $table->date('due_date'); // تاريخ الاستحقاق
            $table->date('paid_date')->nullable(); // تاريخ الدفع الفعلي
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            $table->index('deduction_id');
            $table->index('status');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_deduction_installments');
    }
};