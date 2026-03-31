<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payslips', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('staff_id');
            $table->uuid('payroll_cycle_id');
            $table->uuid('salary_structure_id')->nullable(); // نسخة من الهيكل وقت الصرف
            
            // 💰 الحسابات المالية
            $table->decimal('gross_salary', 15, 2)->default(0); // الإجمالي قبل الخصم
            $table->decimal('total_allowances', 15, 2)->default(0);
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('total_bonuses', 15, 2)->default(0);
            $table->decimal('net_salary', 15, 2)->default(0); // الصافي المستحق
            
            // 📊 بيانات الحضور والغياب المؤثرة
            $table->integer('working_days')->default(0);
            $table->integer('absent_days')->default(0);
            $table->integer('leave_days')->default(0);
            $table->decimal('overtime_hours', 6, 2)->default(0);
            $table->decimal('overtime_pay', 15, 2)->default(0);
            
            // ✅ الحالة
            $table->enum('status', ['draft', 'approved', 'paid', 'cancelled'])->default('draft');
            $table->boolean('is_locked')->default(false); // لمنع التعديل بعد الصرف
            
            $table->text('notes')->nullable();
            
            // التتبع
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->uuid('created_by')->nullable();
            
            // العلاقات
            $table->foreign('staff_id')->references('id')->on('staff')->cascadeOnDelete();
            $table->foreign('payroll_cycle_id')->references('id')->on('payroll_cycles')->cascadeOnDelete();
            $table->foreign('salary_structure_id')->references('id')->on('salary_structures')->nullOnDelete();
            $table->foreign('approved_by')->references('uuid')->on('admins')->nullOnDelete();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // ضمان عدم تكرار القسيمة لنفس الموظف في نفس الدورة
            $table->unique(['staff_id', 'payroll_cycle_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};