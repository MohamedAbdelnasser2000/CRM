<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('lead_id')->nullable()->unique(); // ربط مع الليد الأصلي
            $table->foreign('lead_id')->references('id')->on('leads')->nullOnDelete();

            $table->string('university')->nullable();
            $table->string('faculty')->nullable();
            $table->string('academic_year')->nullable();
            $table->string('student_id_number')->nullable()->comment('الرقم الجامعي');

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('lead_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};