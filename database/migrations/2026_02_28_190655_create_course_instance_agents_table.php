<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_instance_agents', function (Blueprint $table) {
            $table->id();
            
            // ربط بالموظف (من جدول admins)
            $table->uuid('agent_id');
            $table->foreign('agent_id')
                ->references('uuid')
                ->on('admins')
                ->cascadeOnDelete();
            
            // ربط بنسخة الكورس
            $table->uuid('course_instance_id');
            $table->foreign('course_instance_id')
                ->references('id')
                ->on('course_instances')
                ->cascadeOnDelete();
            
            // تاريخ تعيين الموظف على هذا الكورس
            $table->timestamp('assigned_at')->useCurrent();
            
            // حالة التتبع (نشط/غير نشط)
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // منع التكرار (لا يمكن تعيين موظف لنفس الكورس مرتين)
            $table->unique(['agent_id', 'course_instance_id']);
            
            // فهارس للأداء
            $table->index('agent_id');
            $table->index('course_instance_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instance_agents');
    }
};