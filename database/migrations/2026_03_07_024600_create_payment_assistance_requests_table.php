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
        Schema::create('payment_assistance_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // معلومات الطالب
            $table->uuid('student_id');
            $table->foreign('student_id', 'par_student_fk')
                ->references('id')->on('students')->onDelete('cascade');
            
            // معلومات الكورس
            $table->uuid('course_instance_id');
            $table->foreign('course_instance_id', 'par_course_fk')
                ->references('id')->on('course_instances')->onDelete('cascade');
            
            // معلومات المشرف الذي قدم الطلب
            $table->uuid('agent_id');
            $table->foreign('agent_id', 'par_agent_fk')
                ->references('uuid')->on('admins')->onDelete('cascade');
            
            // سياسة الدفع المقترحة
            $table->uuid('proposed_policy_id')->nullable();
            $table->foreign('proposed_policy_id', 'par_policy_fk')
                ->references('id')->on('payment_policies')->onDelete('set null');
            
            // برنامج المنحة المقترح
            $table->unsignedBigInteger('proposed_scholarship_program_id')->nullable();
            $table->foreign('proposed_scholarship_program_id', 'par_scholarship_fk')
                ->references('id')->on('scholarship_programs')->onDelete('set null');
            
            // حالة الطلب
            $table->enum('status', [
                'pending',           // قيد المراجعة
                'under_review',      // تحت المراجعة من المحاسبة
                'approved',          // موافق عليه
                'rejected',          // مرفوض
                'implemented',       // تم التنفيذ
                'cancelled'          // ملغي
            ])->default('pending');
            
            // نوع المساعدة
            $table->enum('assistance_type', [
                'payment_plan_change',    // تغيير خطة الدفع
                'scholarship_request',    // طلب منحة
                'payment_deferral',       // تأجيل دفع
                'installment_reduction',  // تقليل قيمة القسط
                'full_waiver'             // إعفاء كامل
            ]);
            
            // تفاصيل الطلب
            $table->text('reason')->nullable();
            $table->text('student_financial_situation')->nullable();
            $table->text('agent_notes')->nullable();
            $table->text('review_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // البيانات المالية
            $table->decimal('current_paid_amount', 10, 2)->default(0);
            $table->decimal('current_pending_amount', 10, 2)->default(0);
            $table->decimal('proposed_discount_percent', 5, 2)->nullable();
            $table->decimal('proposed_new_amount', 10, 2)->nullable();
            
            // التواريخ
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('implemented_at')->nullable();
            
            // المراجعين
            $table->uuid('reviewed_by')->nullable();
            $table->foreign('reviewed_by', 'par_reviewed_fk')
                ->references('uuid')->on('admins')->onDelete('set null');
            
            $table->uuid('implemented_by')->nullable();
            $table->foreign('implemented_by', 'par_implemented_fk')
                ->references('uuid')->on('admins')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس للأداء
            $table->index(['status', 'submitted_at']);
            $table->index(['student_id', 'status']);
            $table->index(['course_instance_id', 'status']);
            $table->index(['agent_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_assistance_requests');
    }
};