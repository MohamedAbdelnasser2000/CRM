<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            // ✅ وقت آخر تسجيل خروج
            $table->timestamp('last_logout_at')->nullable()->after('last_login_at');
            
            // ✅ مدة الجلسة الأخيرة بالدقائق (للعرض السريع)
            $table->unsignedInteger('last_session_duration_minutes')->default(0)->after('last_logout_at');
            
            // ✅ إجمالي ساعات العمل عن بُعد لهذا الشهر (للتقارير)
            $table->decimal('monthly_remote_hours', 8, 2)->default(0)->after('last_session_duration_minutes');
            
            // ✅ حالة العمل الحالية: remote/office/offline
            $table->enum('work_mode', ['remote', 'office', 'offline'])->default('offline')->after('is_active');
            
            // ✅ عنوان IP آخر اتصال (للتتبع الأمني)
            $table->string('last_login_ip', 45)->nullable()->change(); // توسيع لدعم IPv6
            
            // ✅ فهرسة للأداء
            $table->index('work_mode');
            $table->index('last_logout_at');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn([
                'last_logout_at',
                'last_session_duration_minutes',
                'monthly_remote_hours',
                'work_mode',
            ]);
            $table->string('last_login_ip', 255)->change(); // إعادة كما كانت
        });
    }
};