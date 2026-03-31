<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_installments', function (Blueprint $table) {
            $table->integer('installment_number')->nullable()->after('amount')
                  ->comment('ترتيب القسط: 1، 2، 3...');
            $table->integer('total_installments')->nullable()->after('installment_number')
                  ->comment('إجمالي عدد الأقساط في الخطة');
            $table->boolean('is_initial')->default(false)->after('total_installments')
                  ->comment('هل هذا القسط هو المقدم/الدفعة الأولى؟');
            
            // فهارس للأداء
            $table->index(['financial_plan_id', 'status', 'due_date']);
            $table->index('installment_number');
        });
    }

    public function down(): void
    {
        Schema::table('payment_installments', function (Blueprint $table) {
            $table->dropIndex(['financial_plan_id', 'status', 'due_date']);
            $table->dropIndex('installment_number');
            $table->dropColumn(['installment_number', 'total_installments', 'is_initial']);
        });
    }
};