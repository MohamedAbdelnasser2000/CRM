<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->decimal('assignment_max_grade', 5, 2)
                  ->nullable()
                  ->default(100)
                  ->after('assignment_due_date')
                  ->comment('الدرجة الكلية للواجب - موحدة لجميع الطلاب');
        });

        // ✅ تحديث البيانات القديمة: نسخ القيمة من جدول التتبع إذا وجدت
        DB::statement('
            UPDATE lectures l
            INNER JOIN lecture_student_tracking lst ON l.id = lst.lecture_id
            SET l.assignment_max_grade = lst.assignment_max_grade
            WHERE lst.assignment_max_grade IS NOT NULL
            AND l.assignment_max_grade IS NULL
            LIMIT 1000
        ');
    }

    public function down()
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->dropColumn('assignment_max_grade');
        });
    }
};