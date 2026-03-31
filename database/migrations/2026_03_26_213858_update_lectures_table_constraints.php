<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            // ✅ جعل program_stage_id nullable (لأنه اختياري)
            if (Schema::hasColumn('lectures', 'program_stage_id')) {
                $table->uuid('program_stage_id')->nullable()->change();
            }
            
            // ✅ إضافة عمود duration_hours إذا لم يكن موجوداً
            if (!Schema::hasColumn('lectures', 'duration_hours')) {
                $table->decimal('duration_hours', 8, 2)->nullable()->after('end_time');
            }
            
            // ✅ إضافة indexes فقط إذا لم تكن موجودة
            $this->addIndexIfNotExists('lectures', 'program_stage_id');
            $this->addIndexIfNotExists('lectures', 'instructor_id');
            $this->addIndexIfNotExists('lectures', 'room_id');
            $this->addIndexIfNotExists('lectures', 'created_by');
        });
    }

    public function down(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            // ✅ حذف الـ indexes بأمان
            $this->dropIndexIfExists('lectures', 'lectures_program_stage_id_index');
            $this->dropIndexIfExists('lectures', 'lectures_instructor_id_index');
            $this->dropIndexIfExists('lectures', 'lectures_room_id_index');
            $this->dropIndexIfExists('lectures', 'lectures_created_by_index');
        });
    }

    /**
     ✅ دالة مساعدة: إضافة Index فقط إذا لم يكن موجوداً
     */
    private function addIndexIfNotExists($table, $column)
    {
        $indexName = "{$table}_{$column}_index";
        
        // التحقق مما إذا كان الـ Index موجوداً
        $exists = DB::select("
            SELECT COUNT(*) as count 
            FROM information_schema.STATISTICS 
            WHERE table_schema = DATABASE() 
            AND table_name = ? 
            AND index_name = ?
        ", [$table, $indexName]);
        
        if ($exists[0]->count == 0) {
            // الـ Index غير موجود، قم بإنشائه
            Schema::table($table, function (Blueprint $table) use ($column, $indexName) {
                $table->index($column, $indexName);
            });
        }
    }

    /**
     ✅ دالة مساعدة: حذف Index فقط إذا كان موجوداً
     */
    private function dropIndexIfExists($table, $indexName)
    {
        try {
            Schema::table($table, function (Blueprint $table) use ($indexName) {
                $table->dropIndex($indexName);
            });
        } catch (\Exception $e) {
            // تجاهل الخطأ إذا كان الـ Index غير موجود
            \Log::info("Index {$indexName} does not exist, skipping...");
        }
    }
};