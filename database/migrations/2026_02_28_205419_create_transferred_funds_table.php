<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transferred_funds', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // ===============================
            // 🔗 العلاقات مع المحافظ (Wallets)
            // ===============================
            
            $table->uuid('from_wallet_id')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('from_wallet_id')->references('id')->on('wallets')->nullOnDelete();
            
            $table->uuid('to_wallet_id')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('to_wallet_id')->references('id')->on('wallets')->nullOnDelete();

            // ===============================
            // 🔗 العلاقات الأخرى
            // ===============================
            
            $table->uuid('payer_id')->nullable();
            $table->string('payer_type')->nullable();
            $table->index(['payer_type', 'payer_id']);

            $table->uuid('receiver_id')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('receiver_id')->references('uuid')->on('admins')->nullOnDelete();

            // ✅ تم التعديل: جعل payment_id بدون Foreign Key لتجنب الخطأ
            $table->uuid('payment_id')->nullable();
            // ✅ تم تعليق Foreign Key
            // $table->foreign('payment_id')->references('id')->on('payments')->nullOnDelete();

            $table->uuid('enrollment_id')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('enrollment_id')->references('id')->on('enrollments')->nullOnDelete();

            $table->uuid('treasury_entry_id')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('treasury_entry_id')->references('id')->on('treasury_entries')->nullOnDelete();

            // ===============================
            // 💰 بيانات التحويل المالية
            // ===============================
            
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('EGP');
            $table->string('payment_method', 50);
            $table->string('transaction_reference')->nullable();
            $table->string('transaction_id')->nullable();

            // ===============================
            // 📎 صورة إيصال التحويل
            // ===============================
            
            $table->string('receipt_image')->nullable();
            $table->string('receipt_image_path')->nullable();
            $table->string('receipt_mime_type')->nullable();
            $table->unsignedBigInteger('receipt_size')->nullable();

            // ===============================
            // ⚙️ الحالة والتتبع
            // ===============================
            
            $table->enum('status', [
                'pending', 'completed', 'cancelled', 'refunded', 'failed',
            ])->default('pending');

            $table->boolean('entered_treasury')->default(false);
            $table->timestamp('treasury_confirmed_at')->nullable();
            $table->text('treasury_notes')->nullable();
            $table->timestamp('transferred_at')->nullable();

            // ===============================
            // 📝 ملاحظات إضافية
            // ===============================
            
            $table->text('notes')->nullable();
            $table->text('transfer_notes')->nullable();
            $table->json('meta_data')->nullable();

            // ===============================
            // 👤 التتبع (Audit)
            // ===============================
            
            $table->uuid('created_by')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();

            $table->uuid('updated_by')->nullable();
            // ✅ تم تعليق Foreign Key مؤقتاً
            // $table->foreign('updated_by')->references('uuid')->on('admins')->nullOnDelete();

            // التواريخ القياسية + Soft Deletes
            $table->timestamps();
            $table->softDeletes();

            // ===============================
            // 🚀 الفهارس (Indexes) للأداء
            // ===============================
            
            $table->index('status');
            $table->index('entered_treasury');
            $table->index('transferred_at');
            $table->index('amount');
            $table->index('payment_method');
            $table->index('from_wallet_id');
            $table->index('to_wallet_id');
            $table->index('receiver_id');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferred_funds');
    }
};