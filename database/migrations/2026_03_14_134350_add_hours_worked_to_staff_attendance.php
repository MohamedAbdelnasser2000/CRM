<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            // إضافة عمود لحساب الساعات الفعلية يومياً
            $table->decimal('hours_worked', 6, 2)->nullable()
                  ->after('check_out_time')
                  ->comment('عدد الساعات الفعلية التي عملها الموظف في هذا اليوم');
            
            // فهرس لتحسين الأداء عند الحساب
            $table->index(['staff_id', 'attendance_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            $table->dropColumn('hours_worked');
        });
    }
};