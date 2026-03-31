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
        Schema::create('lead_payment_policies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // ✅ Lead: الربط بـ leads.id (UUID)
            $table->uuid('lead_id');
            $table->foreign('lead_id')
                ->references('id')
                ->on('leads')
                ->cascadeOnDelete();
            
            // ✅ Payment Policy: الربط بـ payment_policies.id (UUID)
            $table->uuid('payment_policy_id');
            $table->foreign('payment_policy_id')
                ->references('id')
                ->on('payment_policies')
                ->cascadeOnDelete();
            
            // ✅ Agent: الربط بـ admins.uuid (ليس id!)
            $table->uuid('agent_id');
            $table->foreign('agent_id')
                ->references('uuid')  // ← مهم: admins.uuid وليس admins.id
                ->on('admins')
                ->cascadeOnDelete();
            
            // ✅ Call Record: الربط بـ call_records.id (UUID)
            $table->uuid('call_record_id')->nullable();
            $table->foreign('call_record_id')
                ->references('id')
                ->on('call_records')
                ->nullOnDelete();
            
            // المتطلبات
            $table->boolean('requirement_documents')->default(false);
            $table->boolean('requirement_interview')->default(false);
            
            // ملاحظات ومتابعة
            $table->text('policy_notes')->nullable();
            $table->timestamp('policy_followup_date')->nullable();
            
            // الحالة
            $table->enum('status', [
                'pending_admin_review',
                'approved',
                'rejected',
                'requirements_met',
                'requirements_not_met'
            ])->default('pending_admin_review');
            
            $table->enum('outcome', [
                'confirmed', 'interested', 'maybe', 'vip'
            ]);
            
            // المراجعة: الربط بـ admins.uuid (ليس id!)
            $table->uuid('reviewed_by')->nullable();
            $table->foreign('reviewed_by')
                ->references('uuid')  // ← مهم: admins.uuid وليس admins.id
                ->on('admins')
                ->nullOnDelete();
            
            $table->timestamp('reviewed_at')->nullable();
            
            $table->timestamps();
            
            // ✅ فهارس للأداء
            $table->index('status');
            $table->index('agent_id');
            $table->index('lead_id');
            $table->index('policy_followup_date');
            $table->index(['lead_id', 'status']); // مركب للبحث السريع
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_payment_policies');
    }
};