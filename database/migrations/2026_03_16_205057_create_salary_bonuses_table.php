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
        Schema::create('salary_bonuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('staff_id');
            $table->foreign('staff_id')
                  ->references('id')
                  ->on('staff')
                  ->cascadeOnDelete();
            
            $table->string('title'); // "مكافأة أداء", "مكافأة عيد", "عمولة"
            $table->enum('type', ['performance', 'holiday', 'achievement', 'commission', 'other']);
            
            $table->decimal('amount', 15, 2); // قيمة المكافأة
            $table->boolean('is_taxable')->default(false); // هل تخضع للضريبة؟
            
            $table->date('bonus_date'); // تاريخ استحقاق المكافأة
            $table->text('description')->nullable(); // وصف المكافأة
            
            $table->enum('status', ['pending', 'approved', 'paid', 'cancelled'])->default('pending');
            
            $table->uuid('approved_by')->nullable();
            $table->foreign('approved_by')->references('uuid')->on('admins')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('staff_id');
            $table->index('status');
            $table->index('type');
            $table->index('bonus_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_bonuses');
    }
};