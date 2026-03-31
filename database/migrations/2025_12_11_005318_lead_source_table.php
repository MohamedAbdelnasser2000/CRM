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
        Schema::create('lead_sources', function (Blueprint $table) {
            // ✅ Primary Key as UUID
            $table->uuid('id')->primary();

            // 🌐 ثنائي اللغة
            $table->string('name_en');
            $table->string('name_ar');
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();

            // 📁 تصنيف المصدر
            $table->string('category')->nullable()->comment('مثل: digital, social, offline, referral, event');

            // 📊 مؤشرات الأداء (يمكن تحديثها تلقائيًا أو يدويًا)
            $table->unsignedInteger('leads_count')->default(0);
            $table->unsignedInteger('qualified_count')->default(0);
            $table->unsignedInteger('converted_count')->default(0);

            // 📈 نسب التحويل
            $table->decimal('qualification_rate', 5, 2)->nullable(); // qualified / leads
            $table->decimal('conversion_rate', 5, 2)->nullable();    // converted / leads

            // 💰 التكاليف
            $table->decimal('total_cost', 12, 2)->default(0.00);
            $table->decimal('cost_per_lead', 10, 2)->nullable();
            $table->decimal('cost_per_qualified', 10, 2)->nullable();
            $table->decimal('cost_per_conversion', 10, 2)->nullable();

            // 💵 العوائد و ROI
            $table->decimal('total_revenue', 12, 2)->default(0.00);
            $table->decimal('roi', 10, 2)->nullable(); // (revenue - cost) / cost

            // ⚙️ تحكم
            $table->boolean('is_active')->default(true);
            $table->boolean('is_trackable')->default(true)->comment('إذا true: تحديث الأرقام تلقائيًا من جدول leads');
            $table->boolean('is_manual_entry_allowed')->default(true);

            // 👤 معلومات إدارية - ✅ معدلة لدعم UUID
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            
            // ✅ إضافة Foreign Key للأعمدة من نوع UUID
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            $table->foreign('updated_by')->references('uuid')->on('admins')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });

        // 🔍 فهارس أداء
        Schema::table('lead_sources', function (Blueprint $table) {
            $table->index('category');
            $table->index('is_active');
            $table->index(['leads_count', 'conversion_rate']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_sources');
    }
};