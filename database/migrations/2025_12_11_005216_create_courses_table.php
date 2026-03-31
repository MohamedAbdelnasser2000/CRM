<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->uuid('id')->primary(); // ← تغيير هنا
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->text('description_ar');
            $table->text('description_en');
            $table->text('objectives_ar')->nullable();
            $table->text('objectives_en')->nullable();
            $table->text('requirements_ar')->nullable();
            $table->text('requirements_en')->nullable();
            $table->text('outcomes_ar')->nullable();
            $table->text('outcomes_en')->nullable();
            
            // ✅ الحقل مع الـ foreign key في نفس الوقت
            $table->foreignId('course_type_id')->nullable()->constrained()->onDelete('set null');
            
            $table->boolean('is_certified')->default(false);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
             
            $table->uuid('created_by');
            $table->foreign('created_by')->references('uuid')->on('admins');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};