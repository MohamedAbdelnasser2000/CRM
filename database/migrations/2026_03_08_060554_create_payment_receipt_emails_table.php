<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_receipt_emails', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // معلومات الطالب والدفع
            $table->uuid('student_id');
            $table->foreign('student_id', 'pre_student_fk')
                ->references('id')->on('students')->onDelete('cascade');
            
            $table->uuid('installment_id')->nullable();
            $table->foreign('installment_id', 'pre_installment_fk')
                ->references('id')->on('payment_installments')->onDelete('set null');
            
            $table->unsignedBigInteger('enrollment_id')->nullable();
            $table->foreign('enrollment_id', 'pre_enrollment_fk')
                ->references('id')->on('enrollments')->onDelete('set null');
            
            // معلومات الإرسال
            $table->string('recipient_email')->notNullable();
            $table->string('subject')->notNullable();
            $table->text('message_body')->nullable();
            $table->string('template_used')->nullable();
            $table->decimal('receipt_amount', 10, 2)->nullable();
            $table->string('receipt_number')->nullable(); // رقم الإيصال الفريد
            
            // حالة الإرسال
            $table->enum('status', [
                'sent',      // تم الإرسال
                'delivered', // تم التسليم
                'opened',    // تم الفتح
                'failed',    // فشل الإرسال
                'bounced',   // ارتد
            ])->default('sent');
            
            // بيانات التتبع
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->text('error_message')->nullable();
            $table->string('message_id')->nullable(); // ID من مزود البريد
            
            // معلومات المرسل
            $table->uuid('sent_by')->notNullable();
            $table->foreign('sent_by', 'pre_sent_by_fk')
                ->references('uuid')->on('admins')->onDelete('cascade');
            
            // بيانات إضافية
            $table->json('meta_data')->nullable();
            $table->text('admin_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس للأداء
            $table->index(['student_id', 'sent_at']);
            $table->index(['installment_id', 'status']);
            $table->index(['sent_by', 'sent_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_receipt_emails');
    }
};