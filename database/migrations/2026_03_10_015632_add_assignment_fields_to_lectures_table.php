<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lectures', function (Blueprint $table) {
            // إضافة أعمدة جديدة
            $table->text('assignment_description_ar')->nullable()->after('notes');
            $table->text('assignment_description_en')->nullable()->after('assignment_description_ar');
            $table->timestamp('assignment_due_date')->nullable()->after('assignment_description_en');
            
            // أو تعديل عمود موجود (يتطلب doctrine/dbal)
            // $table->string('title_ar', 500)->change(); // مثال
        });
    }

    public function down()
    {
        Schema::table('lectures', function (Blueprint $table) {
            // حذف الأعمدة المضافة عند التراجع
            $table->dropColumn([
                'assignment_description_ar',
                'assignment_description_en', 
                'assignment_due_date'
            ]);
        });
    }
};