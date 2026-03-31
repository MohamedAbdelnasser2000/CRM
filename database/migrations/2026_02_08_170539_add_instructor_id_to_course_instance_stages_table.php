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
            // إضافة عمود المدرب (قد يكون فارغًا في البداية)
            $table->uuid('instructor_id')->nullable()->after('program_stage_id');
            
            // إضافة علاقة خارجية مع جدول المدراء/الموظفين
            $table->foreign('instructor_id')
                  ->references('uuid')
                  ->on('admins')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_instance_stages', function (Blueprint $table) {
            // حذف العلاقة الخارجية أولاً
            $table->dropForeign(['instructor_id']);
            // ثم حذف العمود
            $table->dropColumn('instructor_id');
        });
    }
};