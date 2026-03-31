<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // حذف الـ Foreign Key القديم
        DB::statement('ALTER TABLE lectures DROP FOREIGN KEY lectures_instructor_id_foreign');
        
        // إضافة Foreign Key جديد يشير لجدول staff
        Schema::table('lectures', function (Blueprint $table) {
            $table->foreign('instructor_id')
                ->references('id')
                ->on('staff')
                ->onDelete('SET NULL')
                ->onUpdate('CASCADE');
        });
    }

    public function down()
    {
        // العودة للـ Foreign Key القديم
        DB::statement('ALTER TABLE lectures DROP FOREIGN KEY lectures_instructor_id_foreign');
        
        Schema::table('lectures', function (Blueprint $table) {
            $table->foreign('instructor_id')
                ->references('id')
                ->on('instructors')
                ->onDelete('SET NULL');
        });
    }
};