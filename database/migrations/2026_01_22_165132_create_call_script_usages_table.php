<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('call_script_usages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('call_script_id')
                  ->constrained('call_scripts')
                  ->onDelete('cascade');
            $table->foreignUuid('course_instance_id')
                  ->constrained('course_instances')
                  ->onDelete('cascade');
            $table->foreignUuid('used_by')->constrained('admins', 'uuid'); // Sales Agent
            $table->foreignUuid('lead_id')
                  ->constrained('leads')
                  ->onDelete('cascade');
            
            // تفاصيل استخدام السكربت
            $table->integer('blocks_used_count')->default(0); // عدد الـ blocks المستخدمة
            $table->text('blocks_used_ids')->nullable(); // JSON array of block IDs
            $table->boolean('script_followed')->nullable(); // هل اتبع الوكيل السكربت؟
            
            // تقييم السكربت نفسه
            $table->integer('script_effectiveness')->nullable(); // فعالية السكربت (1-5)
            $table->text('script_feedback')->nullable(); // ملاحظات على السكربت
            
            $table->timestamp('used_at');
            $table->integer('duration_seconds')->nullable();
            $table->string('outcome')->nullable(); // interested, not_interested, callback, enrolled
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // فهارس
            $table->index(['used_by', 'used_at']);
            $table->index('call_script_id');
            $table->index('lead_id');
            $table->index('outcome');
        });
    }

    public function down()
    {
        Schema::dropIfExists('call_script_usages');
    }
};