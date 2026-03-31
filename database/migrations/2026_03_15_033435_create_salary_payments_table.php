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
        Schema::create('salary_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('payslip_id');
            $table->foreign('payslip_id')
                  ->references('id')
                  ->on('payslips')
                  ->cascadeOnDelete();
            
            $table->decimal('paid_amount', 15, 2);
            $table->enum('payment_method', ['bank_transfer', 'cash', 'cheque', 'wallet', 'other']);
            
            $table->string('reference_number')->nullable(); // رقم التحويل أو الشيك
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            
            $table->date('payment_date');
            $table->text('notes')->nullable();
            
            $table->uuid('processed_by')->nullable();
            $table->foreign('processed_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('payslip_id');
            $table->index('payment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payments');
    }
};