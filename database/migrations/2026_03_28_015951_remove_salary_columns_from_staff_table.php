<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            // ✅ حذف الأعمدة غير المستخدمة
            $table->dropColumn(['salary_amount', 'salary_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            // ✅ استعادة الأعمدة (للاحتياط فقط)
            $table->decimal('salary_amount', 15, 2)->default(0)->nullable()->after('department_id');
            $table->string('salary_type')->nullable()->after('salary_amount');
        });
    }
};