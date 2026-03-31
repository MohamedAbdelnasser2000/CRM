<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->foreignUuid('agent_id')->constrained('admins', 'uuid')->onDelete('cascade');
            $table->foreignUuid('script_id')->nullable()->constrained('call_scripts')->onDelete('set null');
            $table->string('recording_url')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('next_call_date')->nullable();
            
            // معلومات إضافية عن المكالمة
            $table->enum('call_direction', ['inbound', 'outbound'])->default('outbound');
            $table->integer('attempts')->default(1); // عدد محاولات الاتصال
            $table->boolean('follow_up_required')->default(false);
            
            // معلومات الوقت
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            
            // تقييم سريع
            $table->integer('agent_self_rating')->nullable(); // تقييم الوكيل للمكالمة (1-5)
            $table->text('key_points')->nullable(); // النقاط الرئيسية من المكالمة
            
            // ⚙️ القيم الجديدة من الصورة
            $table->enum('outcome', [
                'confirmed',      // Confirmed
                'interested',     // Interested  
                'maybe',          // Maybe
                'rejected',       // Rejected
                'no_answer',      // No answer
                'vip',            // VIP
                'answer'          // Answer
            ])->nullable();
            
            $table->enum('status', [
                'completed',
                'missed', 
                'scheduled'
            ])->default('completed');
            
            $table->timestamps();
            
            // فهارس
            $table->index(['agent_id', 'created_at']);
            $table->index('lead_id');
            $table->index('outcome');
            $table->index('status');
            $table->index('call_direction');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_records');
    }
};