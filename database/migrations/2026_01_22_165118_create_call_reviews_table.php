<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('call_record_id')
                  ->constrained('call_records')
                  ->onDelete('cascade');
            $table->foreignUuid('reviewer_id')
                  ->constrained('admins', 'uuid')
                  ->onDelete('cascade');
            $table->decimal('quality_score', 3, 1)->nullable(); // من 0.0 إلى 5.0
            $table->text('feedback')->nullable();
            $table->text('recommendations')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
            
            // فهارس
            $table->index('call_record_id');
            $table->index('reviewer_id');
            $table->index('is_resolved');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_reviews');
    }
};