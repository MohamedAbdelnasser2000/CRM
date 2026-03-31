<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_reminders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // معلومات الطالب/القسط
            $table->uuid('student_id');
            $table->foreign('student_id', 'pr_student_fk')
                ->references('id')->on('students')->onDelete('cascade');
            
            $table->char('installment_id', 36)->nullable();
            $table->foreign('installment_id', 'pr_installment_fk')
                ->references('id')->on('payment_installments')->onDelete('set null');
            
            $table->unsignedBigInteger('enrollment_id')->nullable();
            $table->foreign('enrollment_id', 'pr_enrollment_fk')
                ->references('id')->on('enrollments')->onDelete('set null');
            
            // معلومات الإرسال
            $table->enum('channel', ['email', 'whatsapp', 'sms', 'in_app'])->notNullable();
            $table->string('recipient_contact')->nullable(); // email أو phone
            $table->text('subject')->nullable(); // للعناوين فقط
            $table->text('message')->notNullable();
            $table->text('template_used')->nullable();
            
            // حالة الإرسال
            $table->enum('status', [
                'pending',      // في الانتظار
                'sent',         // تم الإرسال
                'delivered',    // تم التسليم
                'read',         // تمت القراءة
                'failed',       // فشل الإرسال
                'bounced',      // ارتد (للإيميل)
                'blocked',      // محظور (لواتساب)
            ])->default('pending');
            
            // بيانات التتبع
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->text('error_message')->nullable();
            $table->text('response_data')->nullable(); // رد من الخدمة الخارجية
            $table->string('message_id')->nullable(); // ID من مزود الخدمة
            
            // بيانات الإرسال
            $table->string('sent_by_type')->nullable(); // Admin, System, Schedule
            $table->uuid('sent_by')->nullable(); // من أرسل التذكير
            $table->foreign('sent_by', 'pr_sent_by_fk')
                ->references('uuid')->on('admins')->onDelete('set null');
            
            $table->uuid('scheduled_by')->nullable();
            $table->foreign('scheduled_by', 'pr_scheduled_by_fk')
                ->references('uuid')->on('admins')->onDelete('set null');
            
            $table->timestamp('scheduled_for')->nullable(); // للجدولة
            
            // محاولات الإعادة
            $table->unsignedTinyInteger('retry_count')->default(0);
            $table->timestamp('last_retry_at')->nullable();
            $table->timestamp('next_retry_at')->nullable();
            
            // بيانات إضافية
            $table->json('meta_data')->nullable(); // بيانات إضافية كـ JSON
            $table->text('admin_notes')->nullable(); // ملاحظات المسؤول
            
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس للأداء
            $table->index(['student_id', 'status']);
            $table->index(['installment_id', 'status']);
            $table->index(['channel', 'status']);
            $table->index(['sent_at', 'status']);
            $table->index(['scheduled_for', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_reminders');
    }
};