<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // المرحلة 1: إنشاء الجدول بدون Foreign Keys
        Schema::create('departments', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('parent_id')->nullable()->comment('NULL = قسم رئيسي');

            $table->string('name_en');
            $table->string('name_ar');
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            $table->string('head_id', 36)->nullable()->comment('مدير القسم (UUID)');
            $table->unsignedInteger('employee_count')->default(0);
            $table->decimal('budget_allocated', 15, 2)->default(0.00);
            $table->decimal('budget_spent', 15, 2)->default(0.00);
            $table->json('objectives')->nullable();
            $table->date('established_at')->nullable();
            $table->date('review_cycle_start')->nullable();
            $table->date('review_cycle_end')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_visible_in_org_chart')->default(true);
            $table->string('created_by', 36)->nullable();
            $table->string('updated_by', 36)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // الفهارس (بدون foreign keys الآن)
            $table->index('parent_id');
            $table->index('head_id');
            $table->index('created_by');
            $table->index('is_active');
            $table->index('created_at');
        });

        // المرحلة 2: إضافة Foreign Keys بعد إنشاء الجدول
        Schema::table('departments', function (Blueprint $table) {
            // المرجع الذاتي
            $table->foreign('parent_id')
                ->references('id')
                ->on('departments')
                ->nullOnDelete();

            // مدير القسم ← admins.uuid
            $table->foreign('head_id')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();

            // من أنشأ ← admins.uuid
            $table->foreign('created_by')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();

            // من عدّل ← admins.uuid
            $table->foreign('updated_by')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        // عند التراجع: احذف الـ foreign keys أولًا (اختياري في Laravel 9+)
        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                $table->dropForeign(['parent_id']);
                $table->dropForeign(['head_id']);
                $table->dropForeign(['created_by']);
                $table->dropForeign(['updated_by']);
            });
        }

        Schema::dropIfExists('departments');
    }
};