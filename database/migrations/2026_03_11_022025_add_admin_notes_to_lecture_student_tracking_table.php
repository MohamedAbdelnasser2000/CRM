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
        Schema::table('lecture_student_tracking', function (Blueprint $table) {
            // إضافة عمود admin_notes إذا لم يكن موجوداً
            if (!Schema::hasColumn('lecture_student_tracking', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('attendance_method');
            }
            
            // إضافة أي أعمدة أخرى ناقصة
            if (!Schema::hasColumn('lecture_student_tracking', 'assignment_status')) {
                $table->string('assignment_status')->default('pending')->after('admin_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lecture_student_tracking', function (Blueprint $table) {
            $table->dropColumn(['admin_notes', 'assignment_status']);
        });
    }
};