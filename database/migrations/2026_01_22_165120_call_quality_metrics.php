<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_quality_metrics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('call_review_id')
                ->constrained('call_reviews')
                ->onDelete('cascade');
            
            // معايير الجودة (كل معيار من 1-5)
            $table->integer('greeting_score')->nullable(); // الترحيب
            $table->integer('product_knowledge_score')->nullable(); // معرفة المنتج
            $table->integer('communication_score')->nullable(); // التواصل
            $table->integer('objection_handling_score')->nullable(); // التعامل مع الاعتراضات
            $table->integer('closing_score')->nullable(); // الإغلاق
            $table->integer('professionalism_score')->nullable(); // الاحترافية
            
            // ملاحظات لكل معيار
            $table->text('greeting_feedback')->nullable();
            $table->text('product_knowledge_feedback')->nullable();
            $table->text('communication_feedback')->nullable();
            $table->text('objection_handling_feedback')->nullable();
            $table->text('closing_feedback')->nullable();
            $table->text('professionalism_feedback')->nullable();
            
            // إجمالي النقاط
            $table->integer('total_score')->nullable(); // من 30
            $table->decimal('percentage_score', 5, 2)->nullable(); // نسبة مئوية
            
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس
            $table->index('call_review_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_quality_metrics');
    }
};