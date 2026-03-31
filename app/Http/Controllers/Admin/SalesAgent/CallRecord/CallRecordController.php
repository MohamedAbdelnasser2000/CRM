<?php

namespace App\Http\Controllers\Admin\SalesAgent\CallRecord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\CallRecord;
use App\Models\CallScript;
use App\Models\CallActivity;
use App\Models\ProgramStage;
use App\Models\SalesAgentDailyPerformance;
use App\Models\Enrollment;
use App\Models\CourseInstance;
use App\Models\Student;
use App\Models\LeadPaymentPolicy;
use App\Models\CourseInstanceStage;
use App\Models\Admin;
use App\Models\LeadScriptHistory;
use App\Models\CallScriptUsage;
use App\Models\EnrollmentFinancialPlan;
use App\Models\PaymentInstallment;
use App\Models\Wallet;
use App\Models\TransferredFund;
use App\Models\PaymentPolicy;
use App\Models\ScholarshipApplication;
use App\Models\FinancialDocument;
use App\Models\FinancialAssessment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class CallRecordController extends Controller
{
    /**
     * ✅ تحديث أو إنشاء سجل الأداء اليومي للوكيل
     *//**
 * ✅ تحديث أو إنشاء سجل الأداء اليومي للوكيل - الإصدار المُصلح
 */
private function updateAgentDailyPerformance($agentUuid, $callRecord)
{
    try {
        $today = Carbon::today();
        
        // ✅ أولاً: البحث عن سجل اليوم أو إنشاؤه
        $performance = SalesAgentDailyPerformance::firstOrNew([
            'agent_id' => $agentUuid,
            'performance_date' => $today,
        ]);
        
        // ✅ ثانياً: حساب القيم الجديدة يدوياً (بدون DB::raw)
        $currentTotalCalls = $performance->exists ? ($performance->total_calls ?? 0) : 0;
        $currentSuccessfulCalls = $performance->exists ? ($performance->successful_calls ?? 0) : 0;
        $currentMissedCalls = $performance->exists ? ($performance->missed_calls ?? 0) : 0;
        
        // ✅ تحديث العدادات
        $performance->total_calls = $currentTotalCalls + 1;
        
        if (in_array($callRecord->outcome, ['confirmed', 'interested', 'vip'])) {
            $performance->successful_calls = $currentSuccessfulCalls + 1;
        }
        
        if ($callRecord->outcome === 'no_answer') {
            $performance->missed_calls = $currentMissedCalls + 1;
        }
        
        $performance->updated_at = now();
        
        // ✅ الحفظ
        $performance->save();
        
        // ✅ إعادة حساب المؤشرات
        $this->recalculatePerformanceMetrics($performance);
        
    } catch (\Exception $e) {
        Log::error('Failed to update agent performance', [
            'agent_id' => $agentUuid,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        // لا نوقف العملية إذا فشل تحديث الأداء
    }
}

    /**
     * ✅ إعادة حساب جميع المؤشرات
     */
    private function recalculatePerformanceMetrics($performance)
    {
        $agentId = $performance->agent_id;
        $date = $performance->performance_date;
        
        $calls = CallRecord::where('agent_id', $agentId)
            ->whereDate('ended_at', $date)
            ->where('status', 'completed')
            ->get();
        
        $totalCalls = $calls->count();
        $successfulCalls = $calls->whereIn('outcome', ['confirmed', 'interested', 'vip'])->count();
        $missedCalls = $calls->where('outcome', 'no_answer')->count();
        $uniqueLeads = $calls->unique('lead_id')->count();
        $qualifiedLeads = $calls->whereIn('outcome', ['confirmed', 'interested', 'vip'])->unique('lead_id')->count();
        $avgDuration = $totalCalls > 0 ? round($calls->avg('duration_seconds') ?? 0) : 0;
        $conversionRate = $uniqueLeads > 0 ? round(($qualifiedLeads / $uniqueLeads) * 100, 2) : 0;
        
        $performance->update([
            'total_calls' => $totalCalls,
            'successful_calls' => $successfulCalls,
            'missed_calls' => $missedCalls,
            'leads_handled' => $uniqueLeads,
            'qualified_leads' => $qualifiedLeads,
            'conversion_rate' => $conversionRate,
            'avg_call_duration_seconds' => $avgDuration,
        ]);
    }

    public function performanceDashboard()
    {
        $agentId = Auth::guard('admin')->user()->uuid;
        
        $todayPerformance = SalesAgentDailyPerformance::where('agent_id', $agentId)
            ->where('performance_date', today())->first();
        
        $weekPerformances = SalesAgentDailyPerformance::where('agent_id', $agentId)
            ->whereBetween('performance_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->orderBy('performance_date', 'desc')->get();
        
        $monthPerformances = SalesAgentDailyPerformance::where('agent_id', $agentId)
            ->whereBetween('performance_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->orderBy('performance_date', 'desc')->get();
        
        $topAgents = SalesAgentDailyPerformance::where('performance_date', today())
            ->orderBy('conversion_rate', 'desc')
            ->orderBy('quality_score', 'desc')
            ->limit(10)
            ->with('agent')->get();
        
        $comparison = $this->getPerformanceComparison($agentId);
        
        return view('Admin.AdminControl.SalesAgent.performance.dashboard', 
            compact('todayPerformance', 'weekPerformances', 'monthPerformances', 'topAgents', 'comparison'));
    }

    /**
     * API: Get course instance details for modal
     */
    public function getInstanceDetails(CourseInstance $instance)
    {
        try {
            $instance->load([
                'course:id,title_ar,title_en,description_ar,description_en,objectives_ar,objectives_en,requirements_ar,requirements_en,outcomes_ar,outcomes_en,course_type_id,is_certified,image',
                'course.courseType:id,name_ar,name_en',
                'instructor:id,first_name,last_name',
                'stages' => function($q) {
                    $q->select('program_stages.id as program_stage_id', 'program_stages.title_ar', 'program_stages.title_en')
                        ->withPivot(['id as pivot_id', 'order as pivot_order', 'scheduled_start_date', 'scheduled_end_date', 'status as pivot_status'])
                        ->reorder('course_instance_stages.order', 'asc');
                }
            ]);
            
            $course = $instance->course;
            $locale = app()->getLocale();
            $getFullName = fn($staff) => $staff ? trim("{$staff->first_name} {$staff->last_name}") ?: null : null;
            
            return response()->json([
                'success' => true,
                'id' => $instance->id,
                'title' => $course ? ($locale == 'ar' ? ($course->title_ar ?? $course->title_en) : ($course->title_en ?? $course->title_ar)) : '',
                'description' => $course ? ($locale == 'ar' ? ($course->description_ar ?? $course->description_en) : ($course->description_en ?? $course->description_ar)) : '',
                'objectives' => $course ? ($locale == 'ar' ? ($course->objectives_ar ?? $course->objectives_en) : ($course->objectives_en ?? $course->objectives_ar)) : '',
                'requirements' => $course ? ($locale == 'ar' ? ($course->requirements_ar ?? $course->requirements_en) : ($course->requirements_en ?? $course->requirements_ar)) : '',
                'outcomes' => $course ? ($locale == 'ar' ? ($course->outcomes_ar ?? $course->outcomes_en) : ($course->outcomes_en ?? $course->objectives_ar)) : '',
                'course_type' => $course?->courseType?->name ?? null,
                'is_certified' => (bool) ($course?->is_certified ?? false),
                'image' => $course?->image ? Storage::url($course->image) : null,
                'status' => $instance->status,
                'instance' => [
                    'start_date' => $instance->start_date ? Carbon::parse($instance->start_date)->translatedFormat('d M Y') : null,
                    'end_date' => $instance->end_date ? Carbon::parse($instance->end_date)->translatedFormat('d M Y') : null,
                    'duration_days' => $instance->duration_days ?? null,
                    'final_price' => $instance->final_price,
                    'delivery_mode' => $instance->delivery_mode,
                    'status' => $instance->status,
                    'enrolled_count' => $instance->enrolled_count ?? 0,
                    'max_students' => $instance->max_students,
                    'instructor' => $instance->instructor ? ['name' => $getFullName($instance->instructor)] : null,
                ],
                'stages' => $instance->stages->map(fn($s) => [
                    'order' => $s->pivot->pivot_order ?? 0,
                    'name' => $s->programStage ? ($locale == 'ar' ? ($s->programStage->title_ar ?? $s->programStage->title_en) : ($s->programStage->title_en ?? $s->programStage->title_ar)) : '',
                    'scheduled_dates' => $s->pivot->scheduled_start_date && $s->pivot->scheduled_end_date
                        ? Carbon::parse($s->pivot->scheduled_start_date)->translatedFormat('d M Y') . ' - ' . Carbon::parse($s->pivot->scheduled_end_date)->translatedFormat('d M Y') : null,
                    'status' => $s->pivot->pivot_status ?? 'not_started',
                    'status_label' => __($s->pivot->pivot_status ?? 'not_started'),
                ]),
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error in getInstanceDetails API', [
                'instance_id' => $instance->id ?? 'unknown', 
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false, 
                'error' => 'Failed to load course instance details', 
                'message' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
    // ==================== Helper Methods ====================

/**
* ✅ التحقق من مبلغ الدفعة الابتدائية بناءً على سياسة الدفع
*/
private function validateInitialPaymentAmount($lead, $paymentPolicyId, $paidAmount)
{
    $paymentPolicy = PaymentPolicy::find($paymentPolicyId);
    if (!$paymentPolicy) {
        return ['valid' => false, 'message' => __('Payment policy not found.')];
    }

    // ✅ إذا لم تكن سياسة تقسيط، لا يوجد قيد على المبلغ
    if ($paymentPolicy->policy_type !== 'installment_plan') {
        return ['valid' => true, 'message' => ''];
    }

    // ✅ حساب المبلغ المطلوب بناءً على نسبة الدفعة الابتدائية
    $initialPercent = $paymentPolicy->initial_payment_percent ?? 0;
    
    // ✅ جلب سعر الكورس من CourseInstance
    $courseInstance = CourseInstance::find($lead->preferred_instance_id);
    if (!$courseInstance) {
        return ['valid' => false, 'message' => __('Course instance not found.')];
    }

    $coursePrice = $courseInstance->final_price ?? 0;
    
    // ✅ تطبيق الخصم إذا كانت هناك منحة
    $discountPercent = $paymentPolicy->scholarship_percent ?? 0;
    $priceAfterDiscount = $coursePrice * (1 - $discountPercent / 100);
    
    // ✅ حساب الدفعة الابتدائية المطلوبة
    $requiredInitialAmount = round($priceAfterDiscount * ($initialPercent / 100), 2);

    // ✅ التحقق من تطابق المبلغ المدفوع مع المطلوب (مع هامش خطأ 0.01 للتقريب)
    if (abs($paidAmount - $requiredInitialAmount) > 0.01) {
        return [
            'valid' => false,
            'message' => __('For installment plans, you must pay exactly the initial payment amount (:amount EGP). Current: :current EGP', [
                'amount' => number_format($requiredInitialAmount, 2),
                'current' => number_format($paidAmount, 2)
            ]),
            'required_amount' => $requiredInitialAmount
        ];
    }

    return ['valid' => true, 'message' => '', 'required_amount' => $requiredInitialAmount];
}
/**
 * ✅ API: Handle payment policy change request from agent
 * Creates a new LeadPaymentPolicy record with pending status
 */
public function requestPolicyChange(Request $request, Lead $lead)
{
    try {
        $currentUser = Auth::guard('admin')->user();
        
        // 🔐 Authorization
        if ($lead->assigned_to !== $currentUser->uuid) {
            return response()->json([
                'success' => false, 
                'message' => __('You are not authorized to modify this lead.')
            ], 403);
        }
        
        // ✅ Validation
        $validated = $request->validate([
            'new_payment_policy_id' => 'required|exists:payment_policies,id',
            'policy_change_notes' => 'nullable|string|max:2000',
            'new_scholarship_reason' => 'nullable|required_if:new_policy_type,scholarship|string',
            'new_scholarship_gpa' => 'nullable|numeric|min:0|max:100',
            'new_scholarship_income' => 'nullable|numeric|min:0',
        ]);
        
        $newPolicy = PaymentPolicy::findOrFail($validated['new_payment_policy_id']);
        
        DB::beginTransaction();
        
        // ✅ Create new LeadPaymentPolicy record (always pending for non-default)
        $leadPaymentPolicy = LeadPaymentPolicy::create([
            'id' => (string) Str::uuid(),
            'lead_id' => $lead->id,
            'payment_policy_id' => $newPolicy->id,
            'agent_id' => $currentUser->uuid,
            'call_record_id' => null, // Will be linked when call ends
            'requirement_documents' => false,
            'requirement_interview' => false,
            'policy_notes' => $validated['policy_change_notes'] ?? null,
            'status' => $newPolicy->is_default ? 'approved' : 'pending_admin_review', // Auto-approve default policies
            'reviewed_by' => $newPolicy->is_default ? $currentUser->uuid : null,
            'reviewed_at' => $newPolicy->is_default ? now() : null,
            'outcome' => $lead->status,
        ]);
        
        // ✅ Handle scholarship data if applicable
        if ($newPolicy->policy_type === 'scholarship' && $validated['new_scholarship_reason']) {
            $scholarshipApplication = ScholarshipApplication::create([
                'id' => (string) Str::uuid(),
                'lead_id' => $lead->id,
                'scholarship_program_id' => $newPolicy->scholarship_program_id,
                'reason' => $validated['new_scholarship_reason'],
                'submitted_data' => [
                    'gpa' => $validated['new_scholarship_gpa'] ?? null,
                    'monthly_income' => $validated['new_scholarship_income'] ?? null,
                    'policy_id' => $newPolicy->id,
                    'submitted_by_agent' => $currentUser->uuid,
                    'change_request' => true,
                ],
                'status' => 'pending',
                'reviewed_by' => null,
            ]);
        }
        
        DB::commit();
        
        \Log::info('Payment policy change request submitted', [
            'lead_id' => $lead->id,
            'old_policy_id' => $request->old_policy_id ?? null,
            'new_policy_id' => $newPolicy->id,
            'new_status' => $leadPaymentPolicy->status,
            'agent_id' => $currentUser->uuid,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => $newPolicy->is_default 
                ? __('Policy updated successfully! (Default policy auto-approved)')
                : __('Policy change request submitted! Waiting for accounting approval.'),
            'new_status' => $leadPaymentPolicy->status,
            'is_approved' => $leadPaymentPolicy->status === 'approved',
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error submitting policy change request', [
            'lead_id' => $lead->id ?? 'unknown',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        return response()->json([
            'success' => false,
            'message' => __('Failed to submit request: :error', ['error' => $e->getMessage()])
        ], 500);
    }
}
    /**
     * API: Get script blocks for AJAX loading
     */
    public function getScriptBlocks(CallScript $script)
    {
        try {
            $user = auth()->guard('admin')->user();
            
            if (!$user || !$user->can('view_call_scripts')) {
                return response()->json(['error' => 'Unauthorized', 'success' => false], 403);
            }
            
            $blocks = $script->blocks()
                ->select('id', 'title_ar', 'title_en', 'content_ar', 'content_en', 'order', 'block_type')
                ->orderBy('order')
                ->get();
            
            return response()->json([
                'success' => true,
                'blocks' => $blocks->map(fn($b) => [
                    'id' => $b->id, 
                    'title' => $b->title, 
                    'content' => $b->content, 
                    'order' => $b->order, 
                    'block_type' => $b->block_type
                ])
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error in getScriptBlocks API', [
                'script_id' => $script->id ?? 'unknown', 
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false, 
                'error' => 'Failed to load script blocks', 
                'message' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * API: Get payment policy status for a lead
     */
    public function getLeadPaymentPolicyStatus(Lead $lead)
    {
        $policy = LeadPaymentPolicy::where('lead_id', $lead->id)
            ->whereIn('status', ['pending_admin_review', 'approved', 'rejected'])
            ->orderBy('created_at', 'desc')
            ->first();
        
        return response()->json([
            'has_policy' => (bool) $policy,
            'status' => $policy?->status,
            'is_approved' => $policy?->status === 'approved',
            'policy_name' => $policy?->paymentPolicy?->name ?? null,
            'can_submit_financial_data' => $policy?->status === 'approved',
        ]);
    }

    public function isLeadFinanciallyReady($leadId)
    {
        return LeadPaymentPolicy::where('lead_id', $leadId)->where('status', 'approved')->exists();
    }

    /**
     * عرض واجهة بدء المكالمة
     */
    public function startCall(Lead $lead)
    {
        try {
            $currentUser = Auth::guard('admin')->user();
            if (!$currentUser) {
                return redirect()->route('login')->with('error', __('Session expired. Please login again.'));
            }
            if ($lead->assigned_to !== $currentUser->uuid) {
                abort(403, __('This lead is not assigned to you.'));
            }
            
            $scripts = collect();
            $defaultScript = null;
            $courseInstance = null;
            $blocks = collect();
            $assignedScriptNotes = null;
            $assignedBy = null;
            
            if ($lead->preferred_instance_id) {
                $courseInstance = $lead->preferredInstance;
                if ($courseInstance) {
                    $scripts = $courseInstance->callScripts()
                        ->with(['blocks' => fn($q) => $q->orderBy('order')])
                        ->where('is_active', true)
                        ->get();
                    $assignedScriptData = $this->getAssignedScriptForLead($lead);
                    if ($assignedScriptData) {
                        $defaultScript = $assignedScriptData['script'];
                        $blocks = $defaultScript->blocks->sortBy('order');
                        $assignedScriptNotes = $assignedScriptData['notes'];
                        $assignedBy = $assignedScriptData['assigned_by'];
                    } else {
                        $defaultScript = $scripts->first();
                        if ($defaultScript) {
                            $blocks = $defaultScript->blocks->sortBy('order');
                        }
                    }
                }
            }
            
            // ✅ جلب سياسات الدفع مع معلومات is_default
            $paymentPolicies = PaymentPolicy::active()
                ->orderBy('is_default', 'desc')
                ->orderBy('policy_type')
                ->orderBy('name_en')
                ->get();
            
            // ✅ جلب حالة سياسة الدفع الحالية للـ Lead
            $leadPaymentPolicy = LeadPaymentPolicy::where('lead_id', $lead->id)
                ->whereIn('status', ['pending_admin_review', 'approved', 'rejected'])
                ->orderBy('created_at', 'desc')
                ->first();
            
            $agentStats = $this->getAgentStats($currentUser->uuid);
            $agentcourse = CourseInstanceStage::where('course_instance_id', $lead->preferred_instance_id)
                ->orderBy('order', 'asc')
                ->get();
            
            // ✅ تجهيز بيانات السياسة الحالية للـ JavaScript
            $currentPolicy = $leadPaymentPolicy?->paymentPolicy;
            $currentPolicyData = [
                'type' => $currentPolicy?->policy_type ?? '',
                'discount' => $currentPolicy?->scholarship_percent ?? 0,
                'initialPercent' => $currentPolicy?->initial_payment_percent ?? 0,
                'isDefault' => $currentPolicy?->is_default ?? false,
                'isApproved' => $leadPaymentPolicy?->status === 'approved' ?? false,
            ];
            
            return view('Admin.AdminControl.SalesAgent.call-records.start-call',
                compact('lead', 'scripts', 'defaultScript', 'blocks', 'courseInstance', 'agentStats',
                    'agentcourse', 'assignedScriptNotes', 'assignedBy', 'paymentPolicies', 'leadPaymentPolicy', 'currentPolicyData'));
        } catch (\Exception $e) {
            Log::error('Error in startCall:', [
                'lead_id' => $lead->id ?? 'null',
                'error' => $e->getMessage()
            ]);
            return back()->with('error', __('Unable to load call interface. Please try again.'));
        }
    }

    // ==================== Helper Methods ====================
    
    private function getAssignedScriptForLead($lead)
    {
        $currentScript = $lead->currentAssignedScript;
        
        if ($currentScript && $currentScript->status === 'assigned') {
            return [
                'script' => $currentScript->script, 
                'history' => $currentScript, 
                'notes' => $currentScript->assignment_notes, 
                'assigned_by' => $currentScript->assignedBy?->name
            ];
        }
        
        if ($lead->preferred_instance_id) {
            $defaultScript = CallScript::whereHas('courseInstances', fn($q) => 
                    $q->where('course_instance_id', $lead->preferred_instance_id))
                ->where('is_active', true)
                ->first();
            
            if ($defaultScript) {
                return [
                    'script' => $defaultScript, 
                    'history' => null, 
                    'notes' => __('السكريبت الافتراضي للكورس'), 
                    'assigned_by' => __('النظام')
                ];
            }
        }
        
        return null;
    }

    private function getAgentStats($agentId)
    {
        return cache()->get("agent_stats_{$agentId}", [
            'total_calls' => 0, 
            'confirmed' => 0, 
            'interested' => 0, 
            'rejected' => 0, 
            'no_answer' => 0
        ]);
    }

    private function getPerformanceComparison($agentId)
    {
        $today = SalesAgentDailyPerformance::where('agent_id', $agentId)
            ->where('performance_date', today())->first();
        
        $yesterday = SalesAgentDailyPerformance::where('agent_id', $agentId)
            ->where('performance_date', now()->subDay()->format('Y-m-d'))->first();
        
        $lastWeek = SalesAgentDailyPerformance::where('agent_id', $agentId)
            ->where('performance_date', now()->subWeek()->format('Y-m-d'))->first();
        
        return [
            'today' => $today, 
            'yesterday' => $yesterday, 
            'last_week' => $lastWeek,
            'today_vs_yesterday' => $this->calculateComparison($today, $yesterday),
            'today_vs_last_week' => $this->calculateComparison($today, $lastWeek)
        ];
    }

    private function calculateComparison($current, $previous)
    {
        if (!$current || !$previous) {
            return null;
        }
        
        $metrics = ['total_calls', 'successful_calls', 'conversion_rate', 'quality_score', 'avg_call_duration_seconds'];
        $comparison = [];
        
        foreach ($metrics as $metric) {
            $cv = $current->$metric ?? 0;
            $pv = $previous->$metric ?? 0;
            
            if ($pv > 0) {
                $ch = (($cv - $pv) / $pv) * 100;
                $comparison[$metric] = [
                    'current' => $cv, 
                    'previous' => $pv, 
                    'change' => round($ch, 2), 
                    'trend' => $ch > 0 ? 'up' : ($ch < 0 ? 'down' : 'same')
                ];
            } else {
                $comparison[$metric] = [
                    'current' => $cv, 
                    'previous' => $pv, 
                    'change' => $cv > 0 ? 100 : 0, 
                    'trend' => $cv > 0 ? 'up' : 'same'
                ];
            }
        }
        
        return $comparison;
    }

    /**
    * حفظ نتائج المكالمة - مع تسجيل جميع بيانات استخدام السكريبت وسياسة الدفع وطلب المنحة والتحويلات المالية
    * ⚠️ ملاحظة: لا يتم تسجيل أي تحويل مالي إلا بعد موافقة المحاسب على سياسة الدفع أولاً
    * ⚠️ ملاحظة: لا يتم استخدام الكاش في العمليات المالية لضمان تحديث الأرصدة فوراً
    * ⚠️ ملاحظة: السياسات الافتراضية (is_default=true) تُوافق تلقائياً وتسمح بالدفع فوراً
    */
    public function endCall(Request $request, Lead $lead)
    {
        // ✅ Debug: تسجيل بداية الدالة (للتطوير فقط)
        if (app()->environment('local')) {
            \Log::info('=== CALL endCall START ===', [
                'lead_id' => $lead->id ?? 'null',
                'user_uuid' => auth()->guard('admin')->user()?->uuid,
                'request_outcome' => $request->outcome,
                'request_policy_id' => $request->payment_policy_id,
                'request_duration' => $request->duration_seconds,
            ]);
        }
        
        if (!$lead || !$lead->id) {
            \Log::error('Lead not found', ['lead_param' => $request->route('lead')]);
            return back()->with('error', __('Lead not found.'));
        }
        
        // ✅ Validation Rules الأساسية + حقول التحويل المالي والمحفظة
        $validator = Validator::make($request->all(), [
            'notes' => 'required|string',
            'outcome' => ['required', 'in:confirmed,interested,maybe,rejected,no_answer,vip,answer'],
            'next_call_date' => 'nullable|date|after:now',
            'recording' => 'nullable|file|mimes:mp3,wav,ogg,mp4,m4a',
            'duration_seconds' => 'required|integer|min:0',
            'script_id' => 'nullable|exists:call_scripts,id',
            'key_points' => 'nullable|string',
            'agent_self_rating' => 'nullable|integer|between:1,5',
            'follow_up_required' => 'nullable|boolean',
            'next_script_id' => 'nullable|exists:call_scripts,id',
            'next_script_notes' => 'nullable|string',
            'university' => 'nullable|string',
            'faculty' => 'nullable|string',
            'academic_year' => 'nullable|string',
            'major' => 'nullable|string',
            // ✅ البيانات المالية
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['nullable', 'in:paid,partial,pending'],
            'payment_policy_id' => ['nullable', 'exists:payment_policies,id'],
            'requirement_documents' => 'nullable|boolean',
            'requirement_interview' => 'nullable|boolean',
            'scholarship_reason' => 'nullable|string',
            'scholarship_gpa' => 'nullable|numeric|min:0',
            'scholarship_income' => 'nullable|numeric|min:0',
            'scholarship_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx',
            'blocks_used_count' => 'nullable|integer|min:0',
            'blocks_used_ids' => 'nullable|string',
            'script_followed' => 'nullable|boolean',
            'script_effectiveness' => 'nullable|integer|between:1,5',
            'script_feedback' => 'nullable|string',
            // ✅ حقول التحويل المالي والمحفظة
            'to_wallet_id' => 'nullable|uuid|exists:wallets,id',
            'payment_method' => 'nullable|string',
            'transaction_reference' => 'nullable|string',
            'transfer_notes' => 'nullable|string',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,pdf',
        ]);
        
        // ✅ التحقق الشرطي: لو outcome = confirmed → نطلب سياسة دفع ومبلغ مدفوع
        if ($request->filled('outcome') && $request->outcome === 'confirmed') {
            $validator->addRules([
                'payment_policy_id' => 'required|exists:payment_policies,id',
                'paid_amount' => 'required|numeric|min:0',
                'payment_status' => 'required|in:paid,partial,pending',
                // ✅ إذا كان هناك مبلغ مدفوع، نطلب محفظة الوجهة
                'to_wallet_id' => 'required_if:paid_amount,>,0|uuid|exists:wallets,id',
            ]);
        }
        
        // ✅ لو policy_type = scholarship → scholarship_reason مطلوب
        if ($request->filled('payment_policy_id')) {
            $paymentPolicy = PaymentPolicy::find($request->payment_policy_id);
            if ($paymentPolicy && $paymentPolicy->policy_type === 'scholarship') {
                $validator->addRules([
                    'scholarship_reason' => 'required|string',
                ]);
            }
        }
        
        if ($validator->fails()) {
            \Log::warning('Validation failed', [
                'lead_id' => $lead->id,
                'errors' => $validator->errors()->toArray()
            ]);
            return back()->withErrors($validator)->withInput();
        }
        
        // ✅ ✅ ✅ VALIDATION: التحقق من مبلغ الدفعة الابتدائية لسياسات التقسيط
        if ($request->filled('payment_policy_id') && $request->filled('paid_amount') && $request->paid_amount > 0) {
            $paymentPolicy = PaymentPolicy::find($request->payment_policy_id);
            if ($paymentPolicy && $paymentPolicy->policy_type === 'installment_plan' && $paymentPolicy->initial_payment_percent > 0) {
                // ✅ جلب سعر الكورس من CourseInstance
                $courseInstance = CourseInstance::find($lead->preferred_instance_id);
                if ($courseInstance) {
                    $coursePrice = $courseInstance->final_price ?? 0;
                    // ✅ تطبيق خصم المنحة إذا وجد
                    $discountPercent = $paymentPolicy->scholarship_percent ?? 0;
                    $priceAfterDiscount = $coursePrice * (1 - $discountPercent / 100);
                    // ✅ حساب المبلغ المطلوب للدفعة الابتدائية
                    $initialPercent = $paymentPolicy->initial_payment_percent;
                    $requiredInitialAmount = round($priceAfterDiscount * ($initialPercent / 100), 2);
                    // ✅ التحقق من تطابق المبلغ المدفوع مع المطلوب (مع هامش خطأ 0.01 للتقريب)
                    $paidAmount = round($request->paid_amount, 2);
                    if (abs($paidAmount - $requiredInitialAmount) > 0.01) {
                        \Log::warning('Initial payment amount mismatch', [
                            'lead_id' => $lead->id,
                            'paid_amount' => $paidAmount,
                            'required_amount' => $requiredInitialAmount,
                            'policy_id' => $paymentPolicy->id,
                            'initial_percent' => $initialPercent,
                            'course_price' => $coursePrice,
                            'discount_percent' => $discountPercent,
                            'price_after_discount' => $priceAfterDiscount,
                        ]);
                        return back()->with('error', __('For installment plans, you must pay exactly the initial payment amount (:amount EGP). Current: :current EGP', [
                            'amount' => number_format($requiredInitialAmount, 2),
                            'current' => number_format($paidAmount, 2)
                        ]))->withInput();
                    }
                }
            }
        }
        // ✅ ✅ ✅ END: التحقق من مبلغ الدفعة الابتدائية
        
        DB::beginTransaction();
        try {
            $currentUser = Auth::guard('admin')->user();
            if (!$currentUser) {
                throw new Exception(__('User not authenticated.'));
            }
            if ($lead->assigned_to !== $currentUser->uuid) {
                throw new Exception(__('You are not authorized to record calls for this lead.'));
            }
            
            // ✅ رفع ملف التسجيل
            $recordingUrl = null;
            if ($request->hasFile('recording')) {
                $recordingUrl = $this->uploadRecording($request->file('recording'));
                if (!$recordingUrl) {
                    throw new Exception(__('Failed to upload call recording.'));
                }
            }
            
            // ✅ إنشاء سجل المكالمة
            $callRecord = new CallRecord();
            $callRecord->id = (string) Str::uuid();
            $callRecord->lead_id = $lead->id;
            $callRecord->agent_id = $currentUser->uuid;
            $callRecord->script_id = $request->script_id;
            $callRecord->recording_url = $recordingUrl;
            $callRecord->duration_seconds = $request->duration_seconds;
            $callRecord->notes = $request->notes;
            $callRecord->key_points = $request->key_points;
            $callRecord->agent_self_rating = $request->agent_self_rating;
            $callRecord->next_call_date = $request->next_call_date;
            $callRecord->outcome = $request->outcome;
            $callRecord->follow_up_required = $request->boolean('follow_up_required') ?? false;
            $callRecord->status = 'completed';
            $callRecord->call_direction = 'outbound';
            $callRecord->started_at = now()->subSeconds($request->duration_seconds);
            $callRecord->ended_at = now();
            $callRecord->save();
            \Log::info('CallRecord saved', ['call_record_id' => $callRecord->id]);
            
            // ✅ ربط المكالمة بالسكريبت المستخدم
            $this->linkCallToScript($callRecord, $lead, $request);
            
            // ✅ تحديث بيانات الليد
            if ($request->filled('university')) {
                $lead->university = $request->university;
            }
            if ($request->filled('faculty')) {
                $lead->faculty = $request->faculty;
            }
            if ($request->filled('academic_year')) {
                $lead->academic_year = $request->academic_year;
            }
            if ($request->filled('major')) {
                $lead->major = $request->major;
            }
            $lead->status = $this->getLeadStatusFromOutcome($request->outcome);
            $lead->save();
            \Log::info('Lead updated', ['lead_status' => $lead->status]);
            
            // ==================== معالجة سياسة الدفع ====================
            $approvedPolicy = null;
            $paymentPolicy = null;
            $policyId = null;
            $isDefaultPolicy = false;
            
            if ($request->filled('payment_policy_id')) {
                // ✅ التحقق من وجود سياسة نشطة للـ Lead (لمنع التكرار)
                if ($this->hasActivePaymentPolicy($lead->id)) {
                    $existingPolicy = LeadPaymentPolicy::where('lead_id', $lead->id)
                        ->whereIn('status', ['pending_admin_review', 'approved'])
                        ->first();
                    if ($existingPolicy && $existingPolicy->payment_policy_id !== $request->payment_policy_id) {
                        // ✅ السماح بتغيير السياسة إذا كانت مرفوضة فقط
                        if ($existingPolicy->status !== 'rejected') {
                            throw new Exception(__('Lead already has an active payment policy (:status). Cannot create a new one. Please wait for approval or rejection first.', [
                                'status' => __($existingPolicy->status)
                            ]));
                        }
                    }
                }
                
                $approvedPolicy = $this->getApprovedPaymentPolicyForLead($lead->id);
                if ($approvedPolicy) {
                    // ✅ سياسة معتمدة موجودة → استخدامها
                    $paymentPolicy = $approvedPolicy->paymentPolicy;
                    $policyId = $approvedPolicy->payment_policy_id;
                    \Log::info('Using approved payment policy', ['lead_id' => $lead->id]);
                } else {
                    $pendingPolicy = LeadPaymentPolicy::where('lead_id', $lead->id)
                        ->where('status', 'pending_admin_review')
                        ->first();
                    if ($pendingPolicy) {
                        // ⏳ تحديث طلب معلق
                        $pendingPolicy->update([
                            'payment_policy_id' => $request->payment_policy_id,
                            'call_record_id' => $callRecord->id,
                            'requirement_documents' => $request->boolean('requirement_documents'),
                            'requirement_interview' => $request->boolean('requirement_interview'),
                            'policy_notes' => $request->policy_notes ?? $pendingPolicy->policy_notes,
                            'policy_followup_date' => $request->policy_followup_date ?? $pendingPolicy->policy_followup_date,
                            'outcome' => $request->outcome,
                            'updated_at' => now(),
                        ]);
                        $paymentPolicy = $pendingPolicy->paymentPolicy;
                        $policyId = $pendingPolicy->payment_policy_id;
                        \Log::info('Pending payment policy updated', ['lead_id' => $lead->id, 'policy_id' => $policyId]);
                    } else {
                        // 🆕 إنشاء طلب جديد
                        $newPolicy = PaymentPolicy::find($request->payment_policy_id);
                        if (!$newPolicy) {
                            throw new Exception(__('Selected payment policy not found.'));
                        }
                        $policyId = $newPolicy->id;
                        $isDefaultPolicy = $newPolicy->is_default;
                        
                        // ✅ إذا كانت السياسة افتراضية (is_default = 1) → الموافقة التلقائية
                        if ($newPolicy->is_default) {
                            // ✅ التحقق من متطلبات المنحة إذا كانت السياسة Scholarship
                            if ($newPolicy->policy_type === 'scholarship' && $newPolicy->scholarship_program_id) {
                                $scholarshipProgram = \App\Models\ScholarshipProgram::find($newPolicy->scholarship_program_id);
                                if ($scholarshipProgram) {
                                    $studentData = [
                                        'gpa' => $request->scholarship_gpa,
                                        'monthly_income' => $request->scholarship_income,
                                    ];
                                    if (!$scholarshipProgram->isEligible($studentData)) {
                                        throw new Exception(__('Student does not meet the eligibility criteria for scholarship program: :program', [
                                            'program' => $scholarshipProgram->name_ar ?? $scholarshipProgram->name_en
                                        ]));
                                    }
                                }
                            }
                            
                            // ✅ إنشاء LeadPaymentPolicy مع الموافقة التلقائية
                            LeadPaymentPolicy::create([
                                'id' => (string) Str::uuid(),
                                'lead_id' => $lead->id,
                                'payment_policy_id' => $policyId,
                                'agent_id' => $currentUser->uuid,
                                'call_record_id' => $callRecord->id,
                                'requirement_documents' => $request->boolean('requirement_documents'),
                                'requirement_interview' => $request->boolean('requirement_interview'),
                                'status' => 'approved', // ✅ الموافقة التلقائية للسياسات الافتراضية
                                'reviewed_by' => $currentUser->uuid,
                                'reviewed_at' => now(),
                                'outcome' => $request->outcome,
                            ]);
                            
                            $approvedPolicy = LeadPaymentPolicy::where('lead_id', $lead->id)
                                ->where('status', 'approved')
                                ->first();
                            $paymentPolicy = $newPolicy;
                            \Log::info('Default payment policy auto-approved', [
                                'lead_id' => $lead->id,
                                'policy_id' => $policyId
                            ]);
                        } else {
                            // 📋 سياسة غير افتراضية → طلب مراجعة فقط
                            LeadPaymentPolicy::create([
                                'id' => (string) Str::uuid(),
                                'lead_id' => $lead->id,
                                'payment_policy_id' => $policyId,
                                'agent_id' => $currentUser->uuid,
                                'call_record_id' => $callRecord->id,
                                'requirement_documents' => $request->boolean('requirement_documents'),
                                'requirement_interview' => $request->boolean('requirement_interview'),
                                'status' => 'pending_admin_review',
                                'outcome' => $request->outcome,
                            ]);
                            $paymentPolicy = $newPolicy;
                            \Log::info('New payment policy created (pending review)', [
                                'lead_id' => $lead->id,
                                'policy_id' => $policyId
                            ]);
                        }
                    }
                }
            }
            
            // 🔐 معالجة طلب المنحة (فقط لو السياسة Scholarship ومعتمدة)
            if ($paymentPolicy && $paymentPolicy->policy_type === 'scholarship' && $approvedPolicy) {
                $documents = [];
                if ($request->hasFile('scholarship_documents')) {
                    foreach ($request->file('scholarship_documents') as $file) {
                        try {
                            $safeLeadId = str_replace('-', '_', $lead->id);
                            $path = $file->store('scholarship-applications/' . $safeLeadId, 'public');
                            if (!$path) {
                                throw new Exception(__('Failed to upload document: ') . $file->getClientOriginalName());
                            }
                            $documents[] = [
                                'file_path' => $path,
                                'file_name' => $file->getClientOriginalName(),
                                'mime_type' => $file->getMimeType(),
                                'size' => $file->getSize(),
                            ];
                        } catch (\Exception $e) {
                            \Log::error('Scholarship document upload failed', [
                                'file' => $file->getClientOriginalName(),
                                'error' => $e->getMessage()
                            ]);
                            throw $e;
                        }
                    }
                }
                
                $scholarshipApplication = ScholarshipApplication::create([
                    'id' => (string) Str::uuid(),
                    'lead_id' => $lead->id,
                    'scholarship_program_id' => $paymentPolicy->scholarship_program_id,
                    'reason' => $request->scholarship_reason,
                    'submitted_data' => [
                        'gpa' => $request->scholarship_gpa,
                        'monthly_income' => $request->scholarship_income,
                        'policy_id' => $paymentPolicy->id,
                        'submitted_by_agent' => $currentUser->uuid,
                    ],
                    'status' => 'pending',
                    'reviewed_by' => null,
                ]);
                
                $financialAssessment = FinancialAssessment::create([
                    'id' => (string) Str::uuid(),
                    'lead_id' => $lead->id,
                    'status' => 'pending',
                    'notes' => __('Created automatically from scholarship application'),
                    'reviewed_by' => null,
                ]);
                
                foreach ($documents as $doc) {
                    FinancialDocument::create([
                        'id' => (string) Str::uuid(),
                        'assessment_id' => $financialAssessment->id,
                        'document_type' => 'scholarship_application',
                        'file_path' => $doc['file_path'],
                        'file_name' => $doc['file_name'],
                        'mime_type' => $doc['mime_type'],
                        'size' => $doc['size'],
                    ]);
                }
                \Log::info('Scholarship application created', [
                    'application_id' => $scholarshipApplication->id,
                    'lead_id' => $lead->id
                ]);
            }
            // ==================== نهاية معالجة سياسة الدفع ====================
            
            // ==================== ✅ تسجيل التحويل المالي (TransferredFund) - بدون كاش ====================
            // 🔐 شرط حاسم: لا نسجل أي تحويل مالي إلا إذا كانت سياسة الدفع معتمدة
            if ($request->filled('paid_amount') && $request->paid_amount > 0 && $request->filled('to_wallet_id')) {
                // ✅ التحقق من وجود سياسة دفع معتمدة قبل تسجيل أي تحويل
                $approvedPolicyForTransfer = $this->getApprovedPaymentPolicyForLead($lead->id);
                if (!$approvedPolicyForTransfer) {
                    // ⚠️ سياسة الدفع غير معتمدة → لا نسجل التحويل المالي، ولكن نسمح بحفظ المكالمة
                    \Log::warning('Payment rejected: No approved payment policy for financial transfer', [
                        'lead_id' => $lead->id,
                        'paid_amount' => $request->paid_amount,
                        'to_wallet_id' => $request->to_wallet_id,
                    ]);
                    session()->flash('warning_payment',
                        __('تم إدخال مبلغ دفع، ولكن لم يتم تسجيله مالياً لأن سياسة الدفع لم توافق عليها إدارة المحاسبة بعد.'));
                } else {
                    // ✅ سياسة الدفع معتمدة → نسمح بتسجيل التحويل المالي
                    // ✅ رفع صورة الإيصال
                    $receiptPath = null;
                    $receiptName = null;
                    $receiptMime = null;
                    $receiptSize = null;
                    if ($request->hasFile('receipt_image')) {
                        $file = $request->file('receipt_image');
                        $receiptName = $file->getClientOriginalName();
                        $receiptMime = $file->getMimeType();
                        $receiptSize = $file->getSize();
                        $receiptPath = $file->store('transfers/receipts', 'public');
                    }
                    
                    // ✅ إنشاء سجل التحويل
                    $transfer = TransferredFund::create([
                        'id' => (string) Str::uuid(),
                        'from_wallet_id' => null,
                        'to_wallet_id' => $request->to_wallet_id,
                        'payer_id' => $lead->id,
                        'payer_type' => get_class($lead),
                        'receiver_id' => $currentUser->uuid,
                        'payment_id' => null,
                        'enrollment_id' => null,
                        'amount' => $request->paid_amount,
                        'currency' => 'EGP',
                        'payment_method' => $request->payment_method ?? 'cash',
                        'transaction_reference' => $request->transaction_reference ?? null,
                        'receipt_image' => $receiptName,
                        'receipt_image_path' => $receiptPath,
                        'receipt_mime_type' => $receiptMime,
                        'receipt_size' => $receiptSize,
                        'status' => 'completed',
                        'entered_treasury' => true,
                        'treasury_confirmed_at' => now(),
                        'treasury_notes' => "تم التسجيل تلقائياً من مكالمة ID: {$callRecord->id} - Policy Approved",
                        'transferred_at' => now(),
                        'transfer_notes' => $request->transfer_notes ?? "دفعة مسجلة من مكالمة مع {$lead->full_name}",
                        'created_by' => $currentUser->uuid,
                    ]);
                    
                    // ✅ تحديث رصيد المحفظة الوجهة (إضافة المبلغ) - بدون كاش، تحديث فوري
                    $toWallet = Wallet::lockForUpdate()->find($request->to_wallet_id);
                    if ($toWallet && $toWallet->is_active) {
                        $toWallet->increment('current_balance', $request->paid_amount);
                        $toWallet->save();
                    }
                    \Log::info('TransferredFund created - Balance updated immediately (no cache)', [
                        'transfer_id' => $transfer->id,
                        'amount' => $request->paid_amount,
                        'to_wallet_id' => $request->to_wallet_id,
                        'new_balance' => $toWallet->current_balance ?? null,
                    ]);
                }
            }
            // ==================== ✅ نهاية تسجيل التحويل ====================
            
            // ==================== ✅ تسجيل الدفع في Enrollment (التزام الطالب تجاه الكورس) ====================
            if ($request->filled('paid_amount') && $request->paid_amount > 0 && $lead->preferred_instance_id) {
                $studentId = $lead->student?->id ?? $lead->id;
                $enrollment = Enrollment::where('student_id', $studentId)
                    ->where('course_instance_id', $lead->preferred_instance_id)
                    ->first();
                if (!$enrollment && $lead->student) {
                    $enrollment = Enrollment::create([
                        'id' => (string) Str::uuid(),
                        'student_id' => $lead->student->id,
                        'course_instance_id' => $lead->preferred_instance_id,
                        'paid_amount' => 0,
                        'payment_status' => 'pending',
                        'enrollment_status' => 'active',
                    ]);
                }
                if ($enrollment) {
                    $currentPaid = (float) $enrollment->paid_amount;
                    $newPaid = $currentPaid + $request->paid_amount;
                    $courseInstance = $enrollment->courseInstance;
                    $coursePrice = $courseInstance?->final_price ?? 0;
                    $paymentStatus = 'pending';
                    if ($newPaid >= $coursePrice) {
                        $paymentStatus = 'paid';
                    } elseif ($newPaid > 0) {
                        $paymentStatus = 'partial';
                    }
                    $enrollment->update([
                        'paid_amount' => $newPaid,
                        'payment_status' => $paymentStatus,
                        'enrollment_status' => 'active',
                    ]);
                    \Log::info('Enrollment payment updated', [
                        'enrollment_id' => $enrollment->id,
                        'previous_paid' => $currentPaid,
                        'new_paid' => $newPaid,
                        'payment_status' => $paymentStatus,
                        'course_price' => $coursePrice,
                    ]);
                }
            }
            // ==================== ✅ نهاية تسجيل الدفع في Enrollment ====================
            
            // ==================== التحويل التلقائي إلى طالب (فقط مع سياسة معتمدة) ====================
            if ($request->outcome === 'confirmed' && !$lead->student) {
                $approvedPolicy = $approvedPolicy ?? $this->getApprovedPaymentPolicyForLead($lead->id);
                if (!$approvedPolicy) {
                    \Log::warning('Cannot auto-convert lead to student: No approved payment policy', [
                        'lead_id' => $lead->id,
                        'outcome' => $request->outcome
                    ]);
                    $this->updateAgentDailyPerformance($currentUser->uuid, $callRecord);
                    DB::commit();
                    return redirect()->route('sales.agent.my-leads.index')
                        ->with('warning', __('Lead marked as confirmed, but cannot be converted to student until payment policy is approved by accounting manager.'));
                }
                try {
                    $student = $lead->convertToStudent();
                    if (!$student) {
                        throw new Exception(__('Failed to convert lead to student.'));
                    }
                    $student->update(['is_active' => 1]);
                    if ($lead->preferred_instance_id) {
                        $courseInstance = CourseInstance::find($lead->preferred_instance_id);
                        if ($courseInstance) {
                            $paymentPolicy = $approvedPolicy->paymentPolicy;
                            $coursePrice = $courseInstance->final_price;
                            // ✅ تطبيق خصم المنحة
                            $discountPercent = $paymentPolicy?->scholarship_percent ?? 0;
                            $priceAfterDiscount = $coursePrice * (1 - $discountPercent / 100);
                            $paidAmountFromRequest = $request->input('paid_amount', 0);
                            
                            $enrollment = Enrollment::where('student_id', $student->id)
                                ->where('course_instance_id', $courseInstance->id)
                                ->first();
                            if ($enrollment) {
                                $currentPaid = (float) $enrollment->paid_amount;
                                $newPaid = max($currentPaid, $paidAmountFromRequest);
                                $paymentStatus = 'pending';
                                if ($newPaid >= $priceAfterDiscount) {
                                    $paymentStatus = 'paid';
                                } elseif ($newPaid > 0) {
                                    $paymentStatus = 'partial';
                                }
                                $enrollment->update([
                                    'paid_amount' => $newPaid,
                                    'payment_status' => $paymentStatus,
                                    'enrollment_status' => 'active',
                                ]);
                            } else {
                                $paymentStatus = 'pending';
                                if ($paidAmountFromRequest >= $priceAfterDiscount) {
                                    $paymentStatus = 'paid';
                                } elseif ($paidAmountFromRequest > 0) {
                                    $paymentStatus = 'partial';
                                }
                                $enrollment = Enrollment::create([
                                    'id' => (string) Str::uuid(),
                                    'student_id' => $student->id,
                                    'course_instance_id' => $courseInstance->id,
                                    'paid_amount' => $paidAmountFromRequest,
                                    'payment_status' => $paymentStatus,
                                    'enrollment_status' => 'active',
                                ]);
                            }
                            
                            // ✅ إنشاء الخطة المالية (فقط إذا لم تكن موجودة مسبقاً)
                            $financialPlan = EnrollmentFinancialPlan::where('enrollment_id', $enrollment->id)->first();
                            if (!$financialPlan) {
                                $financialPlan = EnrollmentFinancialPlan::create([
                                    'id' => (string) Str::uuid(),
                                    'enrollment_id' => $enrollment->id,
                                    'policy_id' => $paymentPolicy->id,
                                    'total_amount_after_discount' => $priceAfterDiscount,
                                    'plan_type' => $paymentPolicy->policy_type,
                                ]);
                                // توليد الأقساط لو السياسة تقسيط
                                if ($paymentPolicy->policy_type === 'installment_plan' && $paymentPolicy->number_of_installments) {
                                    $this->generateInstallments($financialPlan, $paymentPolicy, $priceAfterDiscount);
                                }
                            }
                        }
                    }
                    $lead->update(['status' => 'confirmed']);
                    $this->sendConversionNotification($lead, $student);
                    \Log::info('Lead converted to student successfully', [
                        'lead_id' => $lead->id,
                        'student_id' => $student->id
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to convert lead to student', [
                        'lead_id' => $lead->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    DB::commit();
                    return redirect()->route('sales.agent.my-leads.index')
                        ->with('warning', __('Call saved, but failed to convert to student: :error', ['error' => $e->getMessage()]));
                }
            }
            // ==================== نهاية التحويل التلقائي ====================
            
            // ✅ إنشاء نشاط المكالمة
            $activity = new CallActivity();
            $activity->id = (string) Str::uuid();
            $activity->lead_id = $lead->id;
            $activity->admin_id = $currentUser->uuid;
            $activity->call_record_id = $callRecord->id;
            $activity->activity_type = 'call';
            $activity->subject = __('Phone Call') . ' - ' . $lead->full_name;
            $activity->description = $request->notes;
            $activity->attachment_url = $recordingUrl;
            $activity->status = 'completed';
            $activity->save();
            \Log::info('CallActivity created', ['activity_id' => $activity->id]);
            
            // ✅ تحديث أداء الوكيل اليومي
            $this->updateAgentDailyPerformance($currentUser->uuid, $callRecord);
            
            DB::commit();
            \Log::info('=== CALL endCall SUCCESS ===', ['call_record_id' => $callRecord->id]);
            return redirect()->route('sales.agent.my-leads.index')
                ->with('success', __('Call completed successfully!'));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('=== CALL endCall FAILED ===', [
                'lead_id' => $lead->id ?? 'unknown',
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'request_data' => $request->except(['recording', 'scholarship_documents', 'password', 'receipt_image'])
            ]);
            return back()->with('error', __('حدث خطأ: :error', ['error' => $e->getMessage()]))->withInput();
        }
    }

    // ==================== Helper Methods ====================
    
    /**
     * ✅ الحصول على سياسة الدفع المعتمدة للـ Lead
     */
    private function getApprovedPaymentPolicyForLead($leadId)
    {
        return LeadPaymentPolicy::where('lead_id', $leadId)
            ->where('status', 'approved')
            ->with('paymentPolicy')
            ->orderBy('updated_at', 'desc')
            ->first();
    }

    /**
     * ✅ رفع ملف التسجيل
     */
    private function uploadRecording($file)
    {
        try {
            $ext = $file->getClientOriginalExtension();
            $filename = 'call_' . time() . '_' . Str::random(8) . '.' . $ext;
            $path = $file->storeAs('call-recordings/' . now()->format('Y/m/d'), $filename, 'public');
            
            if (!$path) {
                \Log::error('File storeAs returned false', ['filename' => $filename]);
                return null;
            }
            
            return Storage::url($path);
            
        } catch (\Exception $e) {
            \Log::error('Recording upload failed', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName(),
                'size' => $file->getSize()
            ]);
            return null;
        }
    }

    /**
     * ✅ الحصول على حالة الليد من النتيجة
     */
    private function getLeadStatusFromOutcome($outcome)
    {
        return match($outcome) {
            'confirmed' => 'confirmed',
            'interested' => 'interested',
            'maybe' => 'maybe',
            'vip' => 'vip',
            'answer' => 'contacted',
            'rejected' => 'rejected',
            'no_answer' => 'no_answer',
            default => 'Un-Assigned'
        };
    }

    /**
     * ✅ ربط المكالمة بالسكريبت المستخدم
     */
    private function linkCallToScript($callRecord, $lead, $request)
    {
        if ($request->filled('script_id')) {
            $scriptId = $request->script_id;
            
            $existingHistory = LeadScriptHistory::where('lead_id', $lead->id)
                ->where('script_id', $scriptId)
                ->where('status', 'assigned')
                ->first();
            
            if ($existingHistory) {
                $existingHistory->update([
                    'status' => 'used',
                    'call_record_id' => $callRecord->id,
                    'used_by_agent' => $callRecord->agent_id,
                    'used_at' => now(),
                ]);
                return $existingHistory;
            }
            
            LeadScriptHistory::create([
                'id' => (string) Str::uuid(),
                'lead_id' => $lead->id,
                'script_id' => $scriptId,
                'used_by_agent' => $callRecord->agent_id,
                'call_record_id' => $callRecord->id,
                'assignment_type' => 'agent_selected',
                'status' => 'used',
                'assigned_at' => now(),
                'used_at' => now(),
            ]);
        }
        
        $currentScript = $lead->currentAssignedScript;
        
        if ($currentScript) {
            $currentScript->update([
                'status' => 'used',
                'call_record_id' => $callRecord->id,
                'used_by_agent' => $callRecord->agent_id,
                'used_at' => now(),
            ]);
            return $currentScript;
        }
        
        return null;
    }

    /**
     * ✅ توليد الأقساط بناءً على سياسة الدفع
     */
    
    /**
     * ✅ توليد الأقساط بدقة حسابية (بدون أخطاء تقريب)
     */
    /**
 * ✅ توليد الأقساط بدقة حسابية + ملء installment_number و is_initial
 */
private function generateInstallments($financialPlan, $paymentPolicy, $totalAmount)
{
    $numInstallments = $paymentPolicy->number_of_installments;
    $initialPercent = $paymentPolicy->initial_payment_percent ?? 0;

    if ($numInstallments > 0 && $numInstallments <= 24) {
        $initialAmount = round($totalAmount * ($initialPercent / 100), 2);
        $remaining = round($totalAmount - $initialAmount, 2);
        
        // ✅ القسط الأول (المقدم) - مع الحقول الجديدة
        \App\Models\PaymentInstallment::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'financial_plan_id' => $financialPlan->id,
            'amount' => $initialAmount,
            'due_date' => now()->toDateString(),
            'status' => 'pending',
            'installment_number' => 1,              // ✅ جديد
            'total_installments' => $numInstallments + 1, // ✅ جديد
            'is_initial' => true,                   // ✅ جديد
        ]);

        // ✅ حساب الأقساط المتبقية بدقة (تجنب أخطاء التقريب)
        $installments = [];
        if ($numInstallments > 0) {
            $perInstallment = round($remaining / $numInstallments, 2);
            for ($i = 1; $i < $numInstallments; $i++) {
                $installments[] = $perInstallment;
            }
            // ✅ آخر قسط = الفرق لضمان تطابق المجموع تمامًا
            $lastAmount = round($remaining - array_sum($installments), 2);
            $installments[] = $lastAmount;
        }

        // ✅ إنشاء الأقساط المتبقية
        foreach ($installments as $index => $amount) {
            \App\Models\PaymentInstallment::create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'financial_plan_id' => $financialPlan->id,
                'amount' => $amount,
                'due_date' => now()->addMonths($index + 1)->toDateString(),
                'status' => 'pending',
                'installment_number' => $index + 2,        // ✅ جديد
                'total_installments' => $numInstallments + 1, // ✅ جديد
                'is_initial' => false,                     // ✅ جديد
            ]);
        }
    }
}
/**
 * ✅ إنشاء قيد خزينة تلقائي عند استلام دفعة
 * تضمن عدم بقاء treasury_entries فارغًا أبدًا
 */
private function createTreasuryEntry(\App\Models\TransferredFund $transfer, $createdBy)
{
    try {
        return \App\Models\TreasuryEntry::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'treasury_id' => config('finance.default_treasury_id', 'main-treasury-uuid'), // عدّل حسب مشروعك
            'reference_id' => $transfer->id,
            'reference_type' => \App\Models\TransferredFund::class,
            'amount' => $transfer->amount,
            'entry_type' => 'incoming',
            'currency' => $transfer->currency,
            'entry_date' => $transfer->transferred_at ?? now(),
            'notes' => "استلام من {$transfer->payer_type}: {$transfer->payer_id} - {$transfer->payment_method} | مكالمة: {$transfer->transfer_notes}",
            'status' => 'posted',
            'is_reconciled' => true,
            'created_by' => $createdBy,
        ]);
    } catch (\Exception $e) {
        \Log::error('Failed to create TreasuryEntry', [
            'transfer_id' => $transfer->id,
            'error' => $e->getMessage()
        ]);
        return null;
    }
}
    /**
     * ✅ إرسال إشعار بتحويل الليد إلى طالب
     */
    private function sendConversionNotification(Lead $lead, Student $student)
    {
        try {
            $admins = Admin::whereHas('roles.permissions', function ($query) {
                    $query->where('name', 'manage_student_services');
                })
                ->where('is_active', true)
                ->get();
            
            if ($admins->count() > 0) {
                // Notification::send($admins, new LeadConvertedToStudentNotification($lead, $student, auth()->user()));
                \Log::info('Conversion notification sent to ' . $admins->count() . ' admins');
            }
        } catch (\Exception $e) {
            \Log::error('Error sending conversion notification', ['error' => $e->getMessage()]);
        }
    }

    // ==================== Helper Methods (أضف هذه الدوال في نهاية الـ Controller) ====================
    
    /**
     * ✅ التحقق من وجود سياسة معلقة أو معتمدة (لمنع التكرار)
     */
    private function hasActivePaymentPolicy($leadId)
    {
        return LeadPaymentPolicy::where('lead_id', $leadId)
            ->whereIn('status', ['pending_admin_review', 'approved', 'requirements_met'])
            ->exists();
    }
}