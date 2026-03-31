<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('attendance_permissions', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->uuid('staff_id');
        $table->foreign('staff_id')->references('id')->on('staff')->cascadeOnDelete();
        $table->date('permission_date');
        $table->time('from_time'); // تخزين الوقت فقط
        $table->time('to_time');   // تخزين الوقت فقط
        $table->enum('type', ['early_departure', 'late_arrival', 'break_outside']);
        $table->text('reason');
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->uuid('approved_by')->nullable();
        $table->foreign('approved_by')->references('uuid')->on('admins')->nullOnDelete(); // احذف إذا لم يكن لديك foreign key
        $table->timestamp('approved_at')->nullable();
        $table->timestamps();
        $table->softDeletes();

        // Indexes
        $table->index('staff_id');
        $table->index('permission_date');
        $table->index('status');
        $table->index('type');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('attendance_permissions');
    }
};