<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            // 🆔 المعرف الفريد (UUID)
            $table->uuid('id')->primary();

            // 👤 معلومات أساسية
            $table->string('full_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // 🎓 بيانات أكاديمية
            $table->string('university')->nullable();
            $table->string('faculty')->nullable();
            $table->string('academic_year')->nullable();

            // 💡 نية التسجيل
            $table->uuid('preferred_course_id')->nullable()
                  ->constrained('courses')
                  ->nullOnDelete();

            $table->uuid('preferred_instance_id')->nullable()
                  ->constrained('course_instances')
                  ->nullOnDelete();

            // 🔗 مصدر الليد (الجديد — الأفضل)
            $table->uuid('lead_source_id')->nullable()
                  ->constrained('lead_sources')
                  ->nullOnDelete();

            // 📝 مصدر الليد (قديم — JSON للتوافق مع الإدخال اليدوي أو القنوات غير المسجلة)
            $table->json('source')->nullable()->comment('للاستخدام المؤقت أو القنوات غير الرسمية');

            // 📝 ملاحظات إضافية
            $table->text('notes')->nullable();

            // 📊 حالة الليد
            $table->string('status')->default('new')->comment('New,Assigned,Un-Assigned,Subscriber');
            $table->boolean('is_active')->default(true);

            // 👥 تعيين ومسؤولية (يفترض أن admins تستخدم BIGINT)

            $table->uuid('assigned_to')->nullable();
            $table->uuid('created_by')->nullable();

            // Foreign keys:
            $table->foreign('assigned_to')->references('uuid')->on('admins')->nullOnDelete();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            // في ملف الهجرة داخل Schema::create
            $table->unique(['email', 'preferred_instance_id'], 'unique_lead_per_instance');
            // ⏱️ تواريخ
            $table->timestamps();
            $table->softDeletes();

            // 🔍 فهارس الأداء (ضرورية في CRM)
            $table->index('phone');
            $table->index('email');
            $table->index('status');
            $table->index('created_at');
            $table->index('preferred_course_id');
            $table->index('preferred_instance_id');
            $table->index('lead_source_id'); // ← مهم جدًا للتقارير
            $table->index('assigned_to');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};