<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('call_script_usages', function (Blueprint $table) {
            $table->decimal('quality_score', 3, 1)->nullable()->after('outcome');
            // مثال: 4.5 أو 3.0
            
            // إضافة فهرس
            $table->index('quality_score');
        });
    }

    public function down()
    {
        Schema::table('call_script_usages', function (Blueprint $table) {
            $table->dropColumn('quality_score');
        });
    }
};