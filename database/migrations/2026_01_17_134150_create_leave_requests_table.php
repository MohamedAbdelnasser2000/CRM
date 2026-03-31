<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('staff_id');
            $table->foreign('staff_id')->references('id')->on('staff')->cascadeOnDelete();
            $table->index('staff_id'); // ← جديد

            $table->uuid('leave_type_id');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->cascadeOnDelete();
            $table->index('leave_type_id'); // ← جديد

            $table->date('start_date');
            $table->date('end_date');
            $table->index(['start_date', 'end_date']); // ← جديد

            $table->integer('total_days');
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->index('status'); // ← جديد

            $table->text('reason')->nullable();
            
            $table->uuid('approved_by')->nullable();
            $table->foreign('approved_by')->references('uuid')->on('admins')->nullOnDelete(); // ← جديد
            $table->index('approved_by'); // ← جديد

            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};