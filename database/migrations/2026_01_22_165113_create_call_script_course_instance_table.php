<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('call_script_course_instance', function (Blueprint $table) {
            $table->uuid('call_script_id');
            $table->uuid('course_instance_id');
            $table->foreignUuid('assigned_by')->constrained('admins', 'uuid');
            $table->timestamp('assigned_at')->nullable();
            
            $table->primary(['call_script_id', 'course_instance_id']);
            $table->foreign('call_script_id')
                  ->references('id')->on('call_scripts')
                  ->onDelete('cascade');
            $table->foreign('course_instance_id')
                  ->references('id')->on('course_instances')
                  ->onDelete('cascade');
            $table->timestamps();
            
            // فهارس
            $table->index('call_script_id');
            $table->index('course_instance_id');
            $table->index('assigned_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('call_script_course_instance');
    }
};