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
        Schema::create('salary_deductions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('staff_id');
            $table->foreign('staff_id')
                  ->references('id')
                  ->on('staff')
                  ->cascadeOnDelete();
            
            $table->string('title'); // "قرض شخصي", "خصم غياب", "تأخير"
            $table->enum('type', ['loan', 'absence', 'late_arrival', 'penalty', 'advance', 'other']);
            
            $table->decimal('total_amount', 15, 2); // المبلغ الإجمالي للخصم
            $table->decimal('deducted_amount', 15, 2)->default(0); // المبلغ المخصوم حتى الآن
            $table->decimal('remaining_amount', 15, 2); // المبلغ المتبقي
            
            // خيارات الأقساط
            $table->boolean('is_installment')->default(false);
            $table->unsignedTinyInteger('installments_count')->nullable(); // عدد الأقساط
            $table->decimal('installment_value', 15, 2)->nullable(); // قيمة القسط
            
            // تواريخ الخصم
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            
            $table->text('reason'); // سبب الخصم
            
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            
            $table->uuid('approved_by')->nullable();
            $table->foreign('approved_by')->references('uuid')->on('admins')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('staff_id');
            $table->index('status');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_deductions');
    }
};