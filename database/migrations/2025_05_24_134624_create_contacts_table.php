<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->nullable();
            $table->string('phone', 20);
            $table->string('subject', 200)->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'read', 'replied'])->default('pending');
            $table->ipAddress('ip_address')->nullable();
            $table->timestamp('read_at')->nullable();

            $table->uuid('assigned_to')->nullable();
            $table->foreign('assigned_to')->references('uuid')->on('admins')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};