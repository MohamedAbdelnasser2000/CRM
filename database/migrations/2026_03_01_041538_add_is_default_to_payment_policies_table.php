<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_policies', function (Blueprint $table) {
            // إضافة العمود بقيمة افتراضية false لضمان عدم تأثر البيانات الحالية
            if (!Schema::hasColumn('payment_policies', 'is_default')) {
                $table->boolean('is_default')->default(false)->after('scholarship_program_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_policies', function (Blueprint $table) {
            $table->dropColumn('is_default');
        });
    }
};