<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_department_reports', function (Blueprint $table) {
            $table->id();
            
            // 🔗 القسم المرتبط (من جدول departments.uuid)
            $table->uuid('department_id');
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('cascade');

            // 📅 تاريخ التقرير (لتمكين تتبع يومي)
            $table->date('report_date');

            // 👥 عدد الموظفين النشطين في هذا القسم في هذا اليوم
            $table->unsignedInteger('employee_count')->default(0);

            // 📊 متوسط أعمار الموظفين (دقة 2 خانة عشرية)
            $table->decimal('average_age', 5, 2)->nullable();

            // 💰 إجمالي الرواتب الشهرية (محسوبة بناءً على نوع الراتب لكل موظف)
            $table->decimal('total_monthly_salary', 15, 2)->default(0.00);

            // 💵 متوسط الراتب الشهري للموظف في القسم
            $table->decimal('average_monthly_salary', 15, 2)->nullable();

            // ⏱️ تواريخ النظام
            $table->timestamps();

            // 🔒 ضمان تفرد التقرير لكل قسم في كل يوم
            $table->unique(['department_id', 'report_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_department_reports');
    }
};