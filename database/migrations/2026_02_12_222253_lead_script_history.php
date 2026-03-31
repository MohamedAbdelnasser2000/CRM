<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_script_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // 🔗 العلاقات الأساسية
            $table->foreignUuid('lead_id')
                  ->constrained('leads')
                  ->onDelete('cascade');
            
            $table->foreignUuid('script_id')
                  ->constrained('call_scripts')
                  ->onDelete('cascade');
            
            $table->foreignUuid('assigned_by')
                  ->nullable()
                  ->constrained('admins', 'uuid')
                  ->onDelete('set null');
            
            $table->foreignUuid('used_by_agent')
                  ->nullable()
                  ->constrained('admins', 'uuid')
                  ->onDelete('set null');
            
            $table->foreignUuid('call_record_id')
                  ->nullable()
                  ->constrained('call_records')
                  ->onDelete('set null');
            
            // 📊 الحالة والتوقيت
            $table->enum('assignment_type', [
                'auto_default',    // السكريبت الافتراضي للكورس إنستانس
                'manager_assigned', // مدير المبيعات عينه
                'agent_selected',   // الوكيل اختاره بنفسه
                'system_suggested'  // النظام اقترحه بناءً على الـ AI/السلوك
            ])->default('auto_default');
            
            $table->enum('status', [
                'assigned',    // تم تعيينه للمكالمة القادمة
                'used',        // تم استخدامه فعليًا في مكالمة
                'skipped',     // تم تخطيه (الوكيل استخدم سكريبت آخر)
                'overridden'   // تم استبداله بسكريبت جديد قبل الاستخدام
            ])->default('assigned');
            
            $table->timestamp('assigned_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamp('skipped_at')->nullable();
            
            // 📝 معلومات إضافية
            $table->text('assignment_notes')->nullable(); // ملاحظات مدير المبيعات
            $table->text('agent_feedback')->nullable();   // تعليق الوكيل بعد الاستخدام
            $table->integer('effectiveness_rating')->nullable()->comment('1-5 من الوكيل');
            
            $table->timestamps();
            
            // 🔍 فهارس للأداء
            $table->index(['lead_id', 'assigned_at']);
            $table->index('script_id');
            $table->index('status');
            $table->index('call_record_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_script_history');
    }
};