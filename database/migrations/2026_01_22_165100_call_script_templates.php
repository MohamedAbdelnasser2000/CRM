<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_script_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('category'); // sales, support, follow_up, objection_handling
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            
            $table->json('blocks_template')->nullable(); // Template structure
            $table->integer('estimated_duration_minutes')->default(5);
            
            $table->boolean('is_active')->default(true);
            $table->integer('usage_count')->default(0);
            
            $table->foreignUuid('created_by')->constrained('admins', 'uuid');
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس
            $table->index('category');
            $table->index('is_active');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_script_templates');
    }
};