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
        Schema::create('lectures', function (Blueprint $table) {
            $table->uuid('id')->primary(); // ← تغيير هنا
            
            $table->uuid('course_instance_id'); // ← تغيير هنا
            $table->foreign('course_instance_id')
                ->references('id')
                ->on('course_instances')
                ->onDelete('cascade');
                
            $table->uuid('instructor_id')->nullable(); // ← تغيير هنا
            $table->foreign('instructor_id')
                ->references('id')
                ->on('instructors')
                ->onDelete('set null');
                
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('set null');
            
            $table->string('title_ar')->nullable(); // ← دعم ثنائي اللغة
            $table->string('title_en')->nullable();
            
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'held', 'cancelled', 'rescheduled'])->default('scheduled');
            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            
            $table->softDeletes(); // ← إضافة هذا
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lectures');
    }
};
