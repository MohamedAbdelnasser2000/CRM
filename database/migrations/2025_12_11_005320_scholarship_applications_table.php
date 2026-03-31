<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_applications', function (Blueprint $table) {
            $table->id();
            
            // ✅ تصحيح: استخدام uuid() لأن جدول leads يستخدم uuid كـ primary key
            $table->uuid('lead_id')->nullable();
            $table->foreign('lead_id')
                ->references('id')
                ->on('leads')
                ->nullOnDelete();
            
            $table->foreignId('scholarship_program_id')
                ->constrained('scholarship_programs')
                ->cascadeOnDelete();
            
            $table->text('reason')->nullable();
            $table->json('submitted_data')->nullable();
            
            $table->enum('status', [
                'pending', 
                'approved', 
                'rejected', 
                'interview_scheduled', 
                'documents_required'
            ])->default('pending');
            
            $table->decimal('granted_percent', 5, 2)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('interview_at')->nullable();
            
            // ✅ reviewed_by: استخدام uuid لأن جدول admins يستخدم uuid
            $table->uuid('reviewed_by')->nullable();
            $table->foreign('reviewed_by')
                ->references('uuid')  // تأكد أن اسم العمود في admins هو 'uuid'
                ->on('admins')
                ->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس للأداء
            $table->index('status');
            $table->index('scholarship_program_id');
            $table->index('lead_id');
            
            // منع تكرار التقديم على نفس البرنامج
            $table->unique(['lead_id', 'scholarship_program_id'], 'unique_lead_program');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_applications');
    }
};