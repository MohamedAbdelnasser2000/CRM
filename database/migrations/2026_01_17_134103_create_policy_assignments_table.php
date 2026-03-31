<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('policy_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('policy_id');
            $table->foreign('policy_id')
                  ->references('id')
                  ->on('attendance_policies')
                  ->cascadeOnDelete();
            $table->index('policy_id'); // لتحسين الأداء عند الجلب عبر السياسة

            $table->uuid('assignable_id');
            $table->string('assignable_type');
            $table->index(['assignable_id', 'assignable_type']); // ضروري للعلاقات المورفية

            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')
                  ->references('uuid')
                  ->on('admins')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('policy_assignments');
    }
};