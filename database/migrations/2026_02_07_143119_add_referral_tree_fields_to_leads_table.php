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
        Schema::table('leads', function (Blueprint $table) {
            // 🌳 نظام الإحالة (Referral Tree System)
            
            // كود الإحالة الفريد لكل طالب
            $table->string('referral_code')->nullable()->after('id')
                  ->comment('Unique referral code for this lead');
            
            // التخصص (يجب أن يكون بعد السنة الدراسية كما في الهيكل الأصلي)
            $table->string('major')->nullable()->after('academic_year')
                  ->comment('Major field of study for the lead');
            
            // الليد الذي أحال هذا الليد (المرشد المباشر)
            $table->uuid('referred_by')->nullable()->after('major')
                  ->comment('The lead who referred this lead (direct referrer)');
            
            // مستوى الإحالة في الشجرة
            $table->integer('referral_level')->default(0)->after('referred_by')
                  ->comment('Level in referral tree (0 = direct, 1 = second level, etc.)');
            
            // بيانات الشجرة الكاملة (هيكل هرمي)
            $table->json('tree_data')->nullable()->after('referral_level')
                  ->comment('Complete referral tree hierarchy (JSON)');
            
            // عدد الإحالات المباشرة
            $table->integer('direct_referrals_count')->default(0)->after('tree_data')
                  ->comment('Number of direct referrals by this lead');
            
            // عدد الإحالات الكلية (مباشرة + غير مباشرة)
            $table->integer('total_referrals_count')->default(0)->after('direct_referrals_count')
                  ->comment('Total referrals (direct + indirect)');
            
            // تاريخ أول إحالة
            $table->timestamp('first_referral_at')->nullable()->after('total_referrals_count')
                  ->comment('Date of first referral made by this lead');
            
            // إضافة فهرس للعلاقة
            $table->foreign('referred_by')
                  ->references('id')
                  ->on('leads')
                  ->nullOnDelete()
                  ->comment('Self-referencing foreign key');
            
            // فهارس للأداء
            $table->index('referral_code');
            $table->index('referred_by');
            $table->index('referral_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // حذف الفهرس أولاً
            $table->dropForeign(['referred_by']);
            $table->dropIndex(['referral_code']);
            $table->dropIndex(['referred_by']);
            $table->dropIndex(['referral_level']);
            
            // حذف الأعمدة
            $table->dropColumn([
                'referral_code',
                'major',  // ← إضافة هذا هنا
                'referred_by',
                'referral_level',
                'tree_data',
                'direct_referrals_count',
                'total_referrals_count',
                'first_referral_at',
            ]);
        });
    }
};