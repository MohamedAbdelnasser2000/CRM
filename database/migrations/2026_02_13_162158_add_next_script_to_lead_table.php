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
        Schema::table('leads', function (Blueprint $table) {
            // إضافة عمود UUID للسكريبت القادم
            $table->uuid('next_script_id')->nullable()->after('status');
            
            // إضافة Foreign Key للربط بجدول السكريبتات
            $table->foreign('next_script_id')
                  ->references('id')
                  ->on('call_scripts')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
            
            // إضافة فهرس للأداء
            $table->index('next_script_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // حذف Foreign Key أولاً
            $table->dropForeign(['next_script_id']);
            
            // حذف الفهرس
            $table->dropIndex(['next_script_id']);
            
            // حذف العمود
            $table->dropColumn('next_script_id');
        });
    }
};