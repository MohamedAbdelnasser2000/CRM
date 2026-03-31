<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lecture_student_tracking', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // الربط مع المحاضرة والطالب
            $table->uuid('lecture_id');
            $table->uuid('student_id'); // أو student_uuid حسب جدول الطلاب
            
            // بيانات الحضور
            $table->boolean('is_attended')->default(false);
            $table->timestamp('attended_at')->nullable();
            $table->string('attendance_method')->nullable(); // email_link, manual, qr_code
            
            // بيانات الواجب
            $table->text('assignment_submission')->nullable(); // رابط الملف أو نص
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('assignment_grade', 5, 2)->nullable();
            $table->text('instructor_feedback')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            // فهارس وعلاقات
            $table->foreign('lecture_id')->references('id')->on('lectures')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            
            // منع تكرار التسجيل لنفس الطالب في نفس المحاضرة
            $table->unique(['lecture_id', 'student_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('lecture_student_tracking');
    }
};