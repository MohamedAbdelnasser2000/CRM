<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_structures', function (Blueprint $table) {
            // إضافة العمود بعد basic_salary مع قيمة افتراضية 'monthly'
            $table->enum('payment_frequency', ['monthly', 'weekly', 'daily', 'hourly'])
                  ->default('monthly')
                  ->after('basic_salary')
                  ->comment('monthly=شهري, weekly=أسبوعي, daily=يومي, hourly=ساعي');
            
            // للمحاسبين بالساعة: إضافة حقل لسعر الساعة (اختياري)
            $table->decimal('hourly_rate', 15, 2)->nullable()->after('payment_frequency')
                  ->comment('سعر الساعة للمحاسبين بنظام الساعة');
            
            // للمحاسبين يومياً/أسبوعياً: أيام العمل المتوقعة في الفترة
            $table->unsignedTinyInteger('expected_days_per_period')->default(30)
                  ->after('hourly_rate')
                  ->comment('عدد أيام العمل المتوقعة في فترة الدفع (لحساب اليومي/الأسبوعي)');
        });

        // ✅ تحديث السجلات الحالية لتكون 'monthly' افتراضياً (للتوافق)
        DB::table('salary_structures')
            ->whereNull('payment_frequency')
            ->update(['payment_frequency' => 'monthly']);
    }

    public function down(): void
    {
        Schema::table('salary_structures', function (Blueprint $table) {
            $table->dropColumn(['payment_frequency', 'hourly_rate', 'expected_days_per_period']);
        });
    }
};