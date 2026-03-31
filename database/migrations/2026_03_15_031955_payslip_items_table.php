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
        Schema::create('payslip_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('payslip_id');
            $table->foreign('payslip_id')
                  ->references('id')
                  ->on('payslips')
                  ->cascadeOnDelete();
            
            $table->string('item_name'); // "Basic Salary", "Housing", "Absence Deduction"
            $table->enum('type', ['earning', 'deduction']);
            $table->string('category')->nullable(); // allowance, overtime, penalty, loan, etc.
            
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            
            // مرجع مرن للعنصر الأصلي (اختياري)
            $table->uuid('reference_id')->nullable();
            $table->string('reference_type')->nullable(); // e.g., "overtime_records", "salary_deductions"
            
            $table->timestamps();
            
            $table->index('payslip_id');
            $table->index(['type', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslip_items');
    }
};