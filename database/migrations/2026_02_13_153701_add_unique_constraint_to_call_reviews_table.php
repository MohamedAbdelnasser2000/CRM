<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // إضافة قيد فريد على عمود call_record_id
        Schema::table('call_reviews', function (Blueprint $table) {
            $table->unique('call_record_id', 'unique_call_review_per_record');
        });
    }

    public function down(): void
    {
        Schema::table('call_reviews', function (Blueprint $table) {
            $table->dropUnique('unique_call_review_per_record');
        });
    }
};