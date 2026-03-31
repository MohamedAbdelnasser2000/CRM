<?php

namespace App\Services;

use App\Models\CallRecord;
use App\Models\CallReview;
use App\Models\CallQualityMetric;
use App\Models\CallScript;
use App\Models\LeadScriptHistory;
use App\Notifications\CallReviewedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class CallReviewService
{
    public function handle(array $data, CallRecord $callRecord): void
    {
        $admin = Auth::guard('admin')->user();

        // 🔒 التحقق من عدم وجود مراجعة سابقة
        $this->ensureNoExistingReview($callRecord);

        try {
            DB::beginTransaction();

            // 1️⃣ إنشاء المراجعة
            $review = CallReview::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'call_record_id' => $callRecord->id,
                'reviewer_id' => $admin->uuid,
                'quality_score' => $data['quality_score'],
                'feedback' => $data['feedback'],
                'recommendations' => $data['recommendations'],
                'is_resolved' => false,
            ]);

            Log::info('Review created successfully', [
                'review_id' => $review->id,
                'call_record_id' => $callRecord->id,
                'quality_score' => $data['quality_score']
            ]);

            // 2️⃣ إنشاء المقاييس إن وجدت
            $this->createMetricsIfExists($data, $review);

            // 3️⃣ تعيين السكريبت القادم
            if (!empty($data['next_script_id'])) {
                $this->assignNextScript($callRecord, $data, $admin);
            }

            // 4️⃣ إرسال إشعار
            $this->notifyAgent($callRecord, $review);

            DB::commit();

            Log::info('Call review completed successfully', [
                'call_record_id' => $callRecord->id,
                'review_id' => $review->id
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in CallReviewService', [
                'call_record_id' => $callRecord->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * 🔒 التحقق من عدم وجود مراجعة سابقة
     */
    private function ensureNoExistingReview(CallRecord $callRecord): void
    {
        if ($callRecord->review()->exists()) {
            Log::warning('Attempt to review already reviewed call', [
                'call_record_id' => $callRecord->id
            ]);
            throw ValidationException::withMessages([
                'call_record_id' => [
                    'هذه المكالمة تم مراجعتها بالفعل. لا يمكن إنشاء مراجعة جديدة.'
                ]
            ]);
        }
    }

    /**
     * إنشاء مقاييس الجودة إن وجدت
     */
    private function createMetricsIfExists(array $data, CallReview $review): void
    {
        $metricFields = [
            'greeting_score',
            'product_knowledge_score',
            'communication_score',
            'objection_handling_score',
            'closing_score',
            'professionalism_score'
        ];

        // التحقق من وجود أي من المقاييس
        $hasMetrics = false;
        foreach ($metricFields as $field) {
            if (!empty($data[$field])) {
                $hasMetrics = true;
                break;
            }
        }

        if (!$hasMetrics) {
            Log::info('No quality metrics provided', ['review_id' => $review->id]);
            return;
        }

        try {
            $metricsData = [
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'call_review_id' => $review->id,
            ];

            foreach ($metricFields as $field) {
                $metricsData[$field] = $data[$field] ?? null;
                $feedbackField = $field . '_feedback';
                $metricsData[$feedbackField] = $data[$feedbackField] ?? null;
            }

            $metric = CallQualityMetric::create($metricsData);

            Log::info('Quality metrics created successfully', [
                'metric_id' => $metric->id,
                'review_id' => $review->id
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create quality metrics', [
                'review_id' => $review->id,
                'error' => $e->getMessage()
            ]);
            // لا نوقف العملية إذا فشلت المقاييس
        }
    }

    /**
     * تعيين السكريبت القادم
     */
    private function assignNextScript(CallRecord $callRecord, array $data, $admin): void
    {
        $lead = $callRecord->lead;

        if (!$lead) {
            throw new \Exception('Lead not found.');
        }

        try {
            // إلغاء السكريبتات السابقة
            $lead->scriptHistory()
                ->where('status', 'assigned')
                ->update([
                    'status' => 'overridden',
                    'skipped_at' => now()
                ]);

            Log::info('Previous scripts overridden', [
                'lead_id' => $lead->id,
                'call_record_id' => $callRecord->id
            ]);

            // إنشاء سجل جديد
            $history = LeadScriptHistory::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'lead_id' => $lead->id,
                'script_id' => $data['next_script_id'],
                'assigned_by' => $admin->uuid,
                'used_by_agent' => $lead->assigned_to,
                'assignment_type' => 'manager_assigned',
                'status' => 'assigned',
                'assignment_notes' => $data['next_script_notes'] 
                    ?? 'تم التعيين بعد مراجعة المكالمة',
                'assigned_at' => now(),
            ]);

            Log::info('Script assigned successfully', [
                'history_id' => $history->id,
                'lead_id' => $lead->id,
                'script_id' => $data['next_script_id']
            ]);

            // إنشاء نشاط في سجل الليد
            $script = CallScript::find($data['next_script_id']);
            $lead->callActivities()->create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'admin_id' => $admin->uuid,
                'lead_id' => $lead->id,
                'activity_type' => 'note',
                'subject' => 'تعيين سكريبت للمكالمة القادمة',
                'description' => 'تم تعيين سكريبت: ' . ($script->title_ar ?? '-') .
                    '. الملاحظات: ' . ($data['next_script_notes'] ?? '-'),
                'status' => 'completed',
            ]);

            Log::info('Activity created for script assignment', ['lead_id' => $lead->id]);

        } catch (\Exception $e) {
            Log::error('Failed to assign script', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * إرسال إشعار للوكيل
     */
    private function notifyAgent(CallRecord $callRecord, CallReview $review): void
    {
        try {
            $agent = $callRecord->agent;

            if ($agent && class_exists(\App\Notifications\CallReviewedNotification::class)) {
                $agent->notify(new CallReviewedNotification($callRecord, $review));
                Log::info('Notification sent to agent', [
                    'agent_id' => $agent->uuid,
                    'call_record_id' => $callRecord->id
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send notification', [
                'call_record_id' => $callRecord->id,
                'error' => $e->getMessage()
            ]);
            // لا نوقف العملية إذا فشل الإشعار
        }
    }
}