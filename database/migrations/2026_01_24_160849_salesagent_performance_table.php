<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salesagent_daily_performance', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // 🔗 الوكيل
            $table->foreignUuid('agent_id')->constrained('admins', 'uuid')->cascadeOnDelete();
            
            // 📅 التاريخ
            $table->date('performance_date'); // تاريخ الأداء (يومي)
            
            // 📞 عدد المكالمات خلال اليوم
            $table->integer('total_calls')->default(0); // Total Calls Today
            
            // 👥 عدد الليادات المعالجة
            $table->integer('leads_handled')->default(0); // Leads Handled
            
            // ✅ عدد الليادات المؤهلة
            $table->integer('qualified_leads')->default(0); // Qualified Leads
            
            // 🎯 نسبة التحويل
            $table->decimal('conversion_rate', 5, 2)->default(0); // Conversion Rate (%)
            
            // ⏱️ متوسط وقت المكالمة
            $table->integer('avg_call_duration_seconds')->default(0); // Avg. Time per Call (ثواني)
            
            // 🏆 درجة الجودة من 100
            $table->integer('quality_score')->default(0); // Quality Score (0-100)
            
            // 📊 مؤشرات إضافية
            $table->integer('successful_calls')->default(0); // Successful Calls
            $table->integer('missed_calls')->default(0); // Missed Calls
            $table->integer('total_contacts')->default(0); // Total Contacts
            $table->integer('converted_leads')->default(0); // Converted Leads
            
            // 💰 مؤشرات مالية
            $table->decimal('revenue_generated', 12, 2)->default(0); // Revenue Generated
            $table->decimal('commission_earned', 12, 2)->default(0); // Commission Earned
            
            // ⭐ تقييم إضافي
            $table->integer('customer_satisfaction_score')->nullable(); // Customer Satisfaction (0-100)
            $table->text('daily_notes')->nullable(); // ملاحظات يومية
            
            // 🏅 الترتيب اليومي
            $table->integer('daily_rank')->nullable(); // الترتيب بين الوكلاء اليوم
            
            // 📊 مؤشرات مراجعة المكالمات
            $table->integer('calls_reviewed')->default(0); // عدد المكالمات المراجعة
            
            // 🔍 فهارس لتحسين الأداء
            $table->index(['agent_id', 'performance_date']); // بحث سريع حسب الوكيل والتاريخ
            $table->index('performance_date'); // تقارير حسب التاريخ
            $table->unique(['agent_id', 'performance_date'], 'unique_agent_daily'); // منع التكرار
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salesagent_daily_performance');
    }
};