<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_instances', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('course_id')->constrained()->onDelete('cascade');
            
            // ✅ instructor_id → staff (UUID)
            $table->foreignUuid('instructor_id')->nullable()->constrained('staff')->onDelete('set null');

            // room_id لا يزال integer (إذا كان جدول rooms يستخدم auto-increment)
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('set null');

            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);
            $table->decimal('discounted_price', 10, 2)->nullable();
            $table->enum('delivery_mode', ['online', 'offline', 'hybrid'])->default('online');
            $table->integer('enrolled_count')->default(0);
            $table->integer('max_students')->default(30);
            $table->integer('min_students')->default(5);
            $table->enum('status', [
                'scheduled', 'open', 'full', 'in_progress', 'completed', 'cancelled', 'on_hold'
            ])->default('scheduled');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            // ✅ created_by → admins (UUID)
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('uuid')->on('admins')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instances');
    }
};