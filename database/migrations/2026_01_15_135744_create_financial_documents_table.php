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
        // 2026_01_15_100002_create_financial_documents_table.php
        Schema::create('financial_documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('assessment_id');
            $table->foreign('assessment_id')->references('id')->on('financial_assessments')->cascadeOnDelete();
            
            $table->string('document_type');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_documents');
    }
};
