<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->decimal('duration_hours', 5, 2)->default(0)->after('title_en'); // أو بعد العمود المناسب
        });
    }

    public function down()
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->dropColumn('duration_hours');
        });
    }
};