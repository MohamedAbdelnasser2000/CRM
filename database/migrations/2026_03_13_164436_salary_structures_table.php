<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('staff_id');
            
            // مكونات الراتب
            $table->decimal('basic_salary', 15, 2)->default(0);
            $table->decimal('housing_allowance', 15, 2)->default(0);
            $table->decimal('transport_allowance', 15, 2)->default(0);
            $table->decimal('other_allowances', 15, 2)->default(0);
            
            // استقطاعات ثابتة شهرية (مثل اشتراكات تأمين)
            $table->decimal('fixed_deductions', 15, 2)->default(0);
            
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            
            // التتبع
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            
            $table->foreign('staff_id')->references('id')->on('staff')->cascadeOnDelete();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            $table->foreign('updated_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('staff_id');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_structures');
    }
};