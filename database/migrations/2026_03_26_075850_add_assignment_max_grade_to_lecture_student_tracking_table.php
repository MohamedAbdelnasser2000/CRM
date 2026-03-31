<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lecture_student_tracking', function (Blueprint $table) {
            // إضافة عمود الدرجة الكلية للواجب (مثال: 15 درجة)
            $table->decimal('assignment_max_grade', 5, 2)->nullable()->after('assignment_grade');
        });
    }

    public function down()
    {
        Schema::table('lecture_student_tracking', function (Blueprint $table) {
            $table->dropColumn('assignment_max_grade');
        });
    }
};