<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            // ✅ حالة سير العمل: pending_department → pending_hr → approved/rejected
            $table->string('workflow_status')->default('pending_department')->after('status');
            $table->uuid('department_reviewed_by')->nullable()->after('approved_by');
            $table->timestamp('department_reviewed_at')->nullable()->after('department_reviewed_by');
            $table->text('department_notes')->nullable()->after('department_reviewed_at');
        });

        // ✅ تحديث السجلات الحالية
        DB::table('leave_requests')->update(['workflow_status' => 'pending_department']);
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropColumn([
                'workflow_status',
                'department_reviewed_by',
                'department_reviewed_at',
                'department_notes'
            ]);
        });
    }
};