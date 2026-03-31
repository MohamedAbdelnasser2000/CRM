<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_cycles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->string('name'); // "January 2026 Payroll"
            $table->string('period_type')->default('monthly'); // monthly, weekly, bi-weekly
            $table->date('start_date');
            $table->date('end_date');
            $table->date('payment_due_date')->nullable();
            
            $table->enum('status', ['draft', 'processing', 'completed', 'locked'])->default('draft');
            
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['start_date', 'end_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_cycles');
    }
};