<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->foreignUuid('admin_id')->constrained('admins', 'uuid')->onDelete('cascade');
            $table->foreignUuid('call_record_id')->nullable()->constrained('call_records')->onDelete('set null');
            $table->enum('activity_type', [
                'call',
                'whatsapp', 
                'email',
                'meeting',
                'note'
            ]);
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->string('attachment_url')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('status', [
                'completed',
                'pending',
                'cancelled'
            ])->default('completed');
            $table->timestamps();
            
            // فهارس
            $table->index('lead_id');
            $table->index('admin_id');
            $table->index('call_record_id');
            $table->index('activity_type');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_activities');
    }
};