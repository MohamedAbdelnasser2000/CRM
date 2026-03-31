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
        Schema::create('instructors', function (Blueprint $table) {
            $table->uuid('id')->primary(); // ← تغيير هنا
            
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->text('bio_ar')->nullable();
            $table->text('bio_en')->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('session_rate', 10, 2)->nullable();
            $table->string('bank_account')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('uuid')->on('admins')->nullOnDelete();
            $table->uuid('admin_id')->nullable();
            $table->foreign('admin_id')->references('uuid')->on('admins')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors'); // ✅ الكلمة كانت مقطوعة: "dro...pIfExists"
    }
};