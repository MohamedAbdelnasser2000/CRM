<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('code')->unique();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('max_discount_percent', 5, 2)->default(100.00);
            $table->boolean('is_active')->default(true);
            $table->boolean('requires_documents')->default(false);
            $table->boolean('requires_interview')->default(false);
            $table->json('eligibility_criteria')->nullable(); // ['min_gpa' => 90, 'max_income' => 5000]
            $table->timestamps();
            
            // فهارس للأداء
            $table->index('code');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_programs');
    }
};