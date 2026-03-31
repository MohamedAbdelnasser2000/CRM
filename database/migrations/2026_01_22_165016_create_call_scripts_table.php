<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('call_scripts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title_ar');
            $table->string('title_en');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignUuid('created_by')->constrained('admins', 'uuid');
            $table->timestamps();
            $table->softDeletes();
            
            // فهارس
            $table->index('is_active');
            $table->index('created_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('call_scripts');
    }
};