<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('recipient_type'); // نموذج المستلم (Lead, Student, etc.)
            $table->uuid('recipient_id');     // ID المستلم
            $table->string('type');           // نوع الإشعار (lecture_created, assignment_submitted, etc.)
            $table->string('channel');        // قناة الإرسال (email, sms, push)
            $table->string('related_type')->nullable(); // النموذج المرتبط
            $table->uuid('related_id')->nullable();     // ID المرتبط
            $table->text('content')->nullable();        // محتوى الإشعار
            $table->timestamp('sent_at')->nullable();   // وقت الإرسال
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->text('error_message')->nullable();  // رسالة الخطأ إذا فشل
            $table->timestamps();
            $table->softDeletes();

            // فهارس للأداء
            $table->index(['recipient_type', 'recipient_id']);
            $table->index(['related_type', 'related_id']);
            $table->index('status');
            $table->index('sent_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_logs');
    }
};