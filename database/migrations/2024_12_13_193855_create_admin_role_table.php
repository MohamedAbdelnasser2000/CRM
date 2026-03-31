<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_role', function (Blueprint $table) {
            $table->id();
            
            // ✅ يجب أن يكون النوع CHAR(36) ليتوافق مع UUID
            $table->char('admin_id', 36);
            $table->char('role_id', 36);
            
            $table->timestamps();

            // ✅ ربط admin_id بعمود uuid في جدول admins
            $table->foreign('admin_id')
                  ->references('uuid') 
                  ->on('admins')
                  ->cascadeOnDelete();

            // ✅ ربط role_id بعمود id في جدول roles (الأغلب أن اسمه id وليس uuid)
            $table->foreign('role_id')
                  ->references('id')  // ⚠️ تم التعديل من 'uuid' إلى 'id'
                  ->on('roles')
                  ->cascadeOnDelete();

            // منع تكرار نفس الدور لنفس المدير
            $table->unique(['admin_id', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_role');
    }
};