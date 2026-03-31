<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            // ✅ إضافة عمود program_stage_id بعد course_instance_id
            $table->uuid('program_stage_id')->nullable()->after('course_instance_id');
            
            // ✅ إضافة مفتاح أجنبي
            $table->foreign('program_stage_id')
                  ->references('id')
                  ->on('program_stages')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();
            
            // ✅ إضافة index لتحسين أداء الاستعلامات
            $table->index('program_stage_id');
        });
    }

    public function down(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->dropForeign(['program_stage_id']);
            $table->dropIndex(['program_stage_id']);
            $table->dropColumn('program_stage_id');
        });
    }
};