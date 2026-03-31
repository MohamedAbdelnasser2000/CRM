<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // تعديل عمود status ليشمل جميع القيم المطلوبة
        DB::statement("ALTER TABLE course_instance_stages 
            MODIFY COLUMN status ENUM('not_started', 'in_progress', 'completed', 'delayed') 
            NOT NULL DEFAULT 'not_started'");
    }

    public function down(): void
    {
        // العودة للقيم القديمة (إذا كانت مختلفة)
        DB::statement("ALTER TABLE course_instance_stages 
            MODIFY COLUMN status ENUM('not_started', 'in_progress', 'completed', 'delayed') 
            NOT NULL DEFAULT 'not_started'");
    }
};