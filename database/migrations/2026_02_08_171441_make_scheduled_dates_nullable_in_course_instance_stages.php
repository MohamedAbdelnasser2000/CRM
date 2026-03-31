<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_instance_stages', function (Blueprint $table) {
            // جعل التواريخ قابلة للـ NULL
            $table->date('scheduled_start_date')->nullable()->change();
            $table->date('scheduled_end_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('course_instance_stages', function (Blueprint $table) {
            // إعادة جعلها إلزامية (قد يسبب مشاكل إذا كانت تحتوي على NULL)
            $table->date('scheduled_start_date')->nullable(false)->change();
            $table->date('scheduled_end_date')->nullable(false)->change();
        });
    }
};