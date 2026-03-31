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
        Schema::create('treasury_entries', function (Blueprint $table) {
            // ✅ المعرف الأساسي باستخدام UUID
            $table->uuid('id')->primary();

            // ===============================
            // 🔗 العلاقات الأساسية
            // ===============================

            // علاقة مع جدول الخزائن (Treasury)
            $table->uuid('treasury_id');
            // $table->foreign('treasury_id')->references('id')->on('treasuries')->cascadeOnDelete();

            // ===============================
            // 🔗 العلاقات المرنة (Polymorphic)
            // ===============================
            // لربط القيد بمصدره (تحويل، مصروف، سند قبض، إلخ)

            $table->uuid('reference_id')->nullable();
            $table->string('reference_type')->nullable();
            $table->index(['reference_type', 'reference_id']);

            // ===============================
            // 💰 بيانات القيد المالية
            // ===============================

            $table->decimal('amount', 15, 2); // المبلغ
            $table->enum('entry_type', ['incoming', 'outgoing']); // نوع القيد: وارد / صادر
            $table->string('currency', 3)->default('EGP'); // العملة

            // ===============================
            // 📅 التواريخ والبيانات الوصفية
            // ===============================

            $table->timestamp('entry_date')->useCurrent(); // تاريخ تنفيذ القيد
            $table->text('notes')->nullable(); // ملاحظات عامة
            $table->json('meta_data')->nullable(); // بيانات إضافية بصيغة JSON

            // ===============================
            // ⚙️ حالة القيد
            // ===============================

            $table->enum('status', [
                'pending',    // قيد معلق للمراجعة
                'posted',     // قيد مرحل (تم ترحيله)
                'cancelled',  // قيد ملغي
                'reversed',   // قيد معكوس
            ])->default('posted');

            $table->boolean('is_reconciled')->default(false); // هل تم تسويته؟

            // ===============================
            // 👤 تتبع من قام بالعمليات (Audit Trail)
            // ===============================

            $table->uuid('created_by')->nullable();
            // $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();

            $table->uuid('updated_by')->nullable();
            // $table->foreign('updated_by')->references('uuid')->on('admins')->nullOnDelete();

            $table->uuid('deleted_by')->nullable();
            // $table->foreign('deleted_by')->references('uuid')->on('admins')->nullOnDelete();

            // ===============================
            // 📊 أعمدة التوقيت القياسية + Soft Deletes
            // ===============================

            $table->timestamps();
            $table->softDeletes();

            // ===============================
            // 🚀 الفهارس (Indexes) لتحسين الأداء
            // ===============================

            $table->index('treasury_id');
            $table->index('entry_type');
            $table->index('entry_date');
            $table->index('status');
            $table->index('created_by');
            $table->index('is_reconciled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treasury_entries');
    }
};