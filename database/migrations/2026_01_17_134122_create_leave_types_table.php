<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('code')->unique();
            $table->integer('default_days_per_year')->default(0);
            $table->boolean('is_paid')->default(true);
            $table->boolean('can_accrue')->default(false);
            $table->boolean('requires_attachment')->default(false);
            $table->timestamps();

            // ✅ مؤشرات موصى بها
            $table->index('code'); // لأنك قد تبحث به
            $table->index('is_paid'); // لفلترة الإجازات المدفوعة/غير المدفوعة
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};