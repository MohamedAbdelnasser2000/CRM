<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_policies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->time('work_start_time');
            $table->time('work_end_time');
            $table->integer('grace_minutes')->default(15);
            $table->boolean('enable_breaks')->default(false);
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('working_days', 7)->nullable();

            // تعريف أعمدة الإشارة
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();

            // ربط بالمفتاح الخارجي: يشير إلى عمود `uuid` في جدول `admins`
            $table->foreign('created_by')
                  ->references('uuid') // ← نعم، العمود اسمه `uuid`
                  ->on('admins')
                  ->nullOnDelete();

            $table->foreign('updated_by')
                  ->references('uuid')
                  ->on('admins')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('attendance_policies', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
        });

        Schema::dropIfExists('attendance_policies');
    }
};