<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // اسم المحفظة (مثال: بنك القاهرة - فرع المعادي، محفظة فودافون الرسمية)
            $table->string('name_ar');
            $table->string('name_en')->nullable();
            
            // نوع المحفظة
            $table->enum('type', [
                'bank',          // حساب بنكي
                'wallet',        // محفظة إلكترونية (فودافون كاش، إنستا باي)
                'cash',          // خزنة كاش
                'credit_card',   // بطاقة ائتمان
            ])->default('bank');
            
            // تفاصيل الحساب
            $table->string('account_number')->nullable(); // رقم الحساب
            $table->string('iban')->nullable(); // رقم الآيبان
            $table->string('branch_name')->nullable(); // اسم الفرع
            $table->string('wallet_number')->nullable(); // رقم المحفظة (للفودافون كاش مثلاً)
            
            // اسم صاحب الحساب (للتحقق)
            $table->string('account_holder_name')->nullable();
            
            // العملة والرصيد
            $table->string('currency', 3)->default('EGP');
            $table->decimal('current_balance', 15, 2)->default(0.00);
            
            // حالة المحفظة
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false); // محفظة افتراضية
            
            // ملاحظات
            $table->text('notes')->nullable();
            
            // التتبع
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس
            $table->index('type');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};