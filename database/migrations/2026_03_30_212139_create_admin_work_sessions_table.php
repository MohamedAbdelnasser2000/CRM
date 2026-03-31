<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_work_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // ✅ ربط بالمسؤول
            $table->uuid('admin_id');
            $table->foreign('admin_id')
                ->references('uuid')
                ->on('admins')
                ->cascadeOnDelete();
            
            // ✅ أوقات الجلسة
            $table->timestamp('login_time');
            $table->timestamp('logout_time')->nullable();
            
            // ✅ المدة بالدقائق (تُحسب تلقائياً عند الخروج)
            $table->unsignedInteger('duration_minutes')->default(0);
            
            // ✅ معلومات الاتصال
            $table->string('ip_address', 45)->nullable();  // IPv4/IPv6
            $table->string('user_agent')->nullable();       // متصفح/جهاز
            $table->string('device_name')->nullable();      // اسم الجهاز (اختياري)
            
            // ✅ نوع العمل
            $table->enum('work_mode', ['remote', 'office'])->default('remote');
            
            // ✅ ملاحظات اختيارية (مثلاً: "عمل من المنزل بسبب...")
            $table->text('notes')->nullable();
            
            // ✅ تتبع الإنشاء/التحديث
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // ✅ فهارس للأداء
            $table->index('admin_id');
            $table->index('login_time');
            $table->index('logout_time');
            $table->index('work_mode');
            
            // ✅ منع تكرار الجلسة النشطة لنفس المسؤول
            $table->unique(['admin_id', 'logout_time'], 'unique_active_session')
                ->where('logout_time IS NULL'); // PostgreSQL syntax - for MySQL use partial index alternative
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_work_sessions');
    }
};