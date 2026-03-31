<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_instance_stages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('course_instance_id'); // ← مرة واحدة فقط
            $table->uuid('program_stage_id');   // ← مرة واحدة فقط
            $table->integer('order')->default(0);
            $table->date('scheduled_start_date');
            $table->date('scheduled_end_date');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
            $table->softDeletes();

            // العلاقات الخارجية
            $table->foreign('course_instance_id')
                ->references('id')
                ->on('course_instances')
                ->cascadeOnDelete();

            $table->foreign('program_stage_id')
                ->references('id')
                ->on('program_stages')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instance_stages');
    }
};