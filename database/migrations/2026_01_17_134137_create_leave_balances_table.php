<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('staff_id');
            $table->foreign('staff_id')
                  ->references('id')
                  ->on('staff')
                  ->cascadeOnDelete();
            $table->index('staff_id'); // لتحسين الأداء عند البحث حسب الموظف

            $table->uuid('leave_type_id');
            $table->foreign('leave_type_id')
                  ->references('id')
                  ->on('leave_types')
                  ->cascadeOnDelete();
            $table->index('leave_type_id'); // لتحسين الأداء عند البحث حسب نوع الإجازة

            $table->decimal('total_allocated', 8, 2)->default(0);
            $table->decimal('used', 8, 2)->default(0);
            // ❌ لا يوجد عمود 'remaining' — يُحسب ديناميكيًا
            
            $table->year('for_year');
            $table->index('for_year'); // لتحسين التصفية حسب السنة

            $table->timestamps();

            // ضمان عدم التكرار: موظف + نوع إجازة + سنة
            $table->unique(['staff_id', 'leave_type_id', 'for_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};