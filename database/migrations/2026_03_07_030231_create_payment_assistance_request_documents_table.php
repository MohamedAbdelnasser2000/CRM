<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payment_assistance_request_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('request_id');
            $table->foreign('request_id', 'pard_request_fk')
                ->references('id')->on('payment_assistance_requests')
                ->onDelete('cascade');
            
            $table->enum('document_type', [
                'financial_proof',
                'income_statement',
                'id_document',
                'other'
            ])->default('other');
            
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('size');
            
            $table->uuid('uploaded_by')->nullable();
            $table->foreign('uploaded_by', 'pard_uploader_fk')
                ->references('uuid')->on('admins')
                ->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
            
            // ✅ ✅ ✅ استخدام اسم فهرس قصير
            $table->index(['request_id', 'document_type'], 'pard_req_doctype_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_assistance_request_documents');
    }
};