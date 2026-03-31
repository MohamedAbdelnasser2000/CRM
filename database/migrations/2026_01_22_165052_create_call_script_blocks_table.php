<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('call_script_blocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('call_script_id')
                  ->constrained('call_scripts')
                  ->onDelete('cascade');
            $table->string('title_ar');
            $table->string('title_en');
            $table->text('content_ar');
            $table->text('content_en');
            $table->string('block_type')->default('custom'); // introduction, objection, closing, custom
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس
            $table->index('call_script_id');
            $table->index('block_type');
            $table->index('order');
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('call_script_blocks');
    }
};