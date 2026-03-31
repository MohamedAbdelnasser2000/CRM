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
        Schema::table('course_instance_stages', function (Blueprint $table) {
            // إضافة الأعمدة المفقودة
            
            // مدة المرحلة بالساعات
            $table->integer('duration_hours')->nullable()->after('order');
            
            // التواريخ الفعلية (قد تختلف عن المجدولة)
            $table->date('actual_start_date')->nullable()->after('scheduled_end_date');
            $table->date('actual_end_date')->nullable()->after('actual_start_date');
            
            // ملاحظات على المرحلة
            $table->text('notes')->nullable()->after('status');
            
            // نسبة الإنجاز (0-100)
            $table->decimal('completion_percentage', 5, 2)->default(0)->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_instance_stages', function (Blueprint $table) {
            $table->dropColumn([
                'duration_hours',
                'actual_start_date',
                'actual_end_date',
                'notes',
                'completion_percentage'
            ]);
        });
    }
};