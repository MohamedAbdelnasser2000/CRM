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
        Schema::create('our_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('services_number')->unique()->comment('Service number from 1 to 4');
            $table->string('services_titleAR');
            $table->string('services_titleEN');
            $table->text('services_descriptionAR');
            $table->text('services_descriptionEN');
            $table->string('icon')->comment('Stores icon classes like fa fa-square-o');
            
            // ✅ 1. عرّف العمود أولًا
            $table->uuid('created_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });

        // ✅ 2. أضف العلاقة بعد إنشاء الجدول
        Schema::table('our_services', function (Blueprint $table) {
            $table->foreign('created_by')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('our_services');
    }
};