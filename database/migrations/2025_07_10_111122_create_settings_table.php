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
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary(); // e.g., 'contact_phone', 'vision_title_en'
            $table->text('value')->nullable(); // يمكن أن يكون JSON، نص، رابط، إلخ
            $table->string('group')->index(); // e.g., 'contact', 'vision', 'social', 'seo'
            $table->string('type')->default('text'); // text, textarea, image, url, email, number, boolean
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};