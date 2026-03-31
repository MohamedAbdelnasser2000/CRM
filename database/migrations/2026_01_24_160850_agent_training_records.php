<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_training_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('agent_id')->constrained('admins', 'uuid');
            $table->foreignUuid('trainer_id')->nullable()->constrained('admins', 'uuid');
            
            $table->foreignUuid('call_script_id')->nullable()->constrained('call_scripts')->nullOnDelete();
            $table->foreignUuid('call_record_id')->nullable()->constrained('call_records')->nullOnDelete();
            
            $table->string('training_type'); // script_training, call_coaching, objection_handling
            $table->text('training_notes')->nullable();
            
            $table->decimal('pre_training_score', 3, 1)->nullable();
            $table->decimal('post_training_score', 3, 1)->nullable();
            $table->decimal('improvement_percentage', 5, 2)->nullable();
            
            $table->boolean('completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            
            // فهارس
            $table->index('agent_id');
            $table->index('trainer_id');
            $table->index('call_script_id');
            $table->index('call_record_id');
            $table->index('training_type');
            $table->index('completed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_training_records');
    }
};