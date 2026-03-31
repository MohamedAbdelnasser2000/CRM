<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->uuid('student_id');
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();

            $table->uuid('course_instance_id'); // ← تغيير هنا
            $table->foreign('course_instance_id')->references('id')->on('course_instances')->cascadeOnDelete();

            $table->decimal('paid_amount', 10, 2)->default(0.00);
            $table->enum('payment_status', ['pending', 'partial', 'paid', 'waived'])->default('pending');
            $table->enum('enrollment_status', ['active', 'dropped', 'completed', 'failed'])->default('active');

            $table->timestamps();
            $table->unique(['student_id', 'course_instance_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};