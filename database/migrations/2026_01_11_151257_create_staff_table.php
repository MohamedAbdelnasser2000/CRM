<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // 👤 البيانات الشخصية
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable(); // ضروري لإرسال OTP
            $table->string('employee_number')->unique()->nullable(); // ← جديد ومهم
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('position')->nullable();
            $table->string('avatar')->nullable();
            // في جدول staff
            $table->index('employee_number'); // ← إضافة هذا السطر
            // 📅 التوظيف
            $table->date('hire_date');
            $table->enum('employment_type', ['full_time', 'part_time', 'contractor']);

            // 🏢 القسم
            $table->uuid('department_id')->nullable();
            $table->foreign('department_id')
                ->references('id')
                ->on('departments')
                ->nullOnDelete();

            // 💰 الراتب
            $table->enum('salary_type', ['hourly', 'daily', 'weekly', 'monthly']);
            $table->decimal('salary_amount', 15, 2);

            // 🔐 حساب النظام
            $table->boolean('has_system_access')->default(false);
            $table->uuid('admin_id')->nullable();
            $table->foreign('admin_id')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();

            // 🎭 الدور
            $table->uuid('role_id')->nullable();

            // ⏱️ تواريخ النظام
            $table->timestamps();
            $table->softDeletes();
        });

        // ربط role_id بعد إنشاء الجدول
        Schema::table('staff', function (Blueprint $table) {
            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('staff')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->dropForeign(['role_id']);
                $table->dropForeign(['department_id']);
                $table->dropForeign(['admin_id']);
            });
        }
        Schema::dropIfExists('staff');
    }
};