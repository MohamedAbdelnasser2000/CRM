<?php

namespace App\Http\Controllers\Admin\Accounting\LeadPaymentPolicy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeadPaymentPolicy;
use App\Models\Lead;
use App\Models\PaymentPolicy;
use App\Models\CallRecord;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class LeadPaymentPolicyController extends Controller
{
    /**
     * عرض جميع طلبات سياسات الدفع للمراجعة
     */
    public function index(Request $request)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
            abort(403, __('You are not authorized to access this page.'));
        }

        $query = LeadPaymentPolicy::with([
            'lead:id,full_name,phone,email,status',
            'paymentPolicy:id,name_ar,name_en,policy_type,scholarship_percent',
            'agent:uuid,name,email',
            'callRecord:id,outcome,duration_seconds',
            'reviewer:uuid,name,email'
        ])->orderBy('created_at', 'desc');

        // 🔍 فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔍 فلترة حسب نوع السياسة
        if ($request->filled('policy_type')) {
            $query->whereHas('paymentPolicy', function($q) use ($request) {
                $q->where('policy_type', $request->policy_type);
            });
        }

        // 🔍 فلترة حسب الوكيل
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        // 🔍 فلترة حسب الليد
        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }

        // 🔍 فلترة حسب التاريخ
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        // 🔍 بحث باسم الطالب أو البريد أو الهاتف
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        // 🔍 فلترة: فقط التي تتطلب متابعة
        if ($request->boolean('requires_followup')) {
            $query->requiresFollowup();
        }

        $policies = $query->paginate(15)->withQueryString();
        $stats = $this->getPolicyStats();
        $agents = Admin::whereHas('roles', function($q) {
            $q->where('name', 'Sales Agent');
        })->get(['uuid', 'name', 'email']);

        return view('Admin.AdminControl.Accounting.LeadPaymentPolicies.index', 
            compact('policies', 'stats', 'agents'));
    }

    /**
     * عرض تفاصيل طلب سياسة دفع
     */
    public function show($id)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
            abort(403, __('You are not authorized to access this page.'));
        }

        $policy = LeadPaymentPolicy::with([
            'lead' => function($q) {
                $q->with(['student', 'preferredInstance.course', 'callRecords']);
            },
            'paymentPolicy',
            'agent:uuid,name,email,phone',
            'callRecord' => function($q) {
                $q->with('script');
            },
            'reviewer:uuid,name,email'
        ])->findOrFail($id);

        // 🔍 جلب الطلبات الأخرى لنفس الليد للمقارنة
        $otherPolicies = LeadPaymentPolicy::where('lead_id', $policy->lead_id)
            ->where('id', '!=', $policy->id)
            ->with('paymentPolicy')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 📊 إحصائيات سريعة للـ Lead
        $leadStats = [
            'total_calls' => $policy->lead->callRecords()->count(),
            'confirmed_calls' => $policy->lead->callRecords()->where('outcome', 'confirmed')->count(),
            'last_call_date' => $policy->lead->callRecords()->latest('created_at')->first()?->created_at,
        ];

        return view('Admin.AdminControl.Accounting.LeadPaymentPolicies.show', 
            compact('policy', 'otherPolicies', 'leadStats'));
    }

    /**
     * عرض نموذج المراجعة
     */
    /**
 * عرض نموذج المراجعة
 */
public function review($id, Request $request)  // ✅ إضافة Request $request هنا
{
    // 🔐 التحقق من الصلاحية
    if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
        abort(403, __('You are not authorized to access this page.'));
    }

    $policy = LeadPaymentPolicy::with([
        'lead',
        'paymentPolicy',
        'agent:uuid,name',
        'callRecord'
    ])->findOrFail($id);

    // 🔐 لا يمكن مراجعة سياسة تم مراجعتها مسبقاً إلا إذا كانت مرفوضة وتحتاج إعادة
    // ✅ الآن $request معرف ويمكن استخدامه
    if ($policy->isApproved() && !$request->boolean('force')) {
        return back()->with('warning', __('This policy has already been approved. Use "force" parameter to re-review.'));
    }

    return view('Admin.AdminControl.Accounting.LeadPaymentPolicies.review', compact('policy'));
}

    /**
     * معالجة مراجعة طلب سياسة الدفع (قبول/رفض/طلب مستندات/طلب مقابلة)
     
    public function submitReview(Request $request, $id)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
            abort(403, __('You are not authorized to access this page.'));
        }

        // ✅ Validation
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'action' => 'required|in:approve,reject,require_documents,require_interview,mark_requirements_met,mark_requirements_not_met',
            'review_notes' => 'nullable|string|max:2000',
            'followup_date' => 'nullable|date|after:now|required_if:action,require_documents,require_interview',
            'rejection_reason' => 'nullable|string|max:1000|required_if:action,reject',
            'override_policy' => 'nullable|boolean',
        ], [
            'action.required' => __('يرجى اختيار إجراء للمراجعة.'),
            'followup_date.required_if' => __('يرجى تحديد تاريخ المتابعة عند طلب مستندات أو مقابلة.'),
            'rejection_reason.required_if' => __('يرجى ذكر سبب الرفض.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $policy = LeadPaymentPolicy::findOrFail($id);
            $currentUser = Auth::guard('admin')->user();
            $currentUuid = $currentUser->uuid;

            // 🔐 تحقق إضافي: لا يمكن تعديل سياسة معتمدة إلا بصلاحية خاصة
            if ($policy->isApproved() && !$request->boolean('override_policy')) {
                if (!$currentUser->can('override_approved_payment_policy')) {
                    throw new \Exception(__('Cannot modify an approved policy without override permission.'));
                }
            }

            $action = $request->action;
            $message = '';

            switch ($action) {
                case 'approve':
                    // ✅ الموافقة على السياسة
                    $policy->approve($currentUuid);
                    $policy->policy_notes = $request->review_notes ?? $policy->policy_notes;
                    $policy->save();
                    
                    // 🔄 تحديث حالة الليد إذا كانت النتيجة confirmed
                    if ($policy->outcome === 'confirmed' && $policy->lead->status !== 'confirmed') {
                        $policy->lead->update(['status' => 'confirmed']);
                    }
                    
                    $message = __('Policy approved successfully! The lead can now proceed with enrollment.');
                    
                    // 📧 إرسال إشعار للوكيل
                    $this->sendPolicyReviewNotification($policy, 'approved', $currentUser);
                    break;

                case 'reject':
                    // ❌ رفض السياسة
                    $policy->reject($currentUuid);
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n\n" : '') . 
                                          __('Rejection Reason: ') . ($request->rejection_reason ?? __('No reason provided.'));
                    $policy->save();
                    
                    $message = __('Policy rejected successfully. The sales agent will be notified.');
                    
                    // 📧 إرسال إشعار للوكيل
                    $this->sendPolicyReviewNotification($policy, 'rejected', $currentUser, $request->rejection_reason);
                    break;

                case 'require_documents':
                    // 📄 طلب مستندات إضافية
                    $policy->updateStatus('pending_admin_review', $currentUuid);
                    $policy->requirement_documents = true;
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n\n" : '') . 
                                          __('Additional Documents Required: ') . ($request->review_notes ?? __('Please provide the required documents.'));
                    $policy->policy_followup_date = $request->followup_date;
                    $policy->save();
                    
                    $message = __('Additional documents requested. The sales agent will be notified to upload them.');
                    
                    // 📧 إرسال إشعار للوكيل
                    $this->sendPolicyReviewNotification($policy, 'documents_required', $currentUser, $request->review_notes);
                    break;

                case 'require_interview':
                    // 🎤 طلب مقابلة
                    $policy->updateStatus('pending_admin_review', $currentUuid);
                    $policy->requirement_interview = true;
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n\n" : '') . 
                                          __('Interview Required: ') . ($request->review_notes ?? __('Please schedule an interview with the lead.'));
                    $policy->policy_followup_date = $request->followup_date;
                    $policy->save();
                    
                    $message = __('Interview requested. Please coordinate with the sales agent to schedule it.');
                    
                    // 📧 إرسال إشعار للوكيل
                    $this->sendPolicyReviewNotification($policy, 'interview_required', $currentUser, $request->review_notes);
                    break;

                case 'mark_requirements_met':
                    // ✅ تأكيد استيفاء المتطلبات
                    $policy->updateStatus('requirements_met', $currentUuid);
                    $policy->policy_notes = $request->review_notes ?? $policy->policy_notes;
                    $policy->save();
                    
                    $message = __('Requirements marked as met. The lead can proceed with enrollment.');
                    break;

                case 'mark_requirements_not_met':
                    // ❌ تأكيد عدم استيفاء المتطلبات
                    $policy->updateStatus('requirements_not_met', $currentUuid);
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n\n" : '') . 
                                          __('Reason: ') . ($request->review_notes ?? __('Requirements not satisfied.'));
                    $policy->save();
                    
                    $message = __('Requirements marked as not met. The sales agent will be notified.');
                    
                    // 📧 إرسال إشعار للوكيل
                    $this->sendPolicyReviewNotification($policy, 'requirements_not_met', $currentUser, $request->review_notes);
                    break;

                default:
                    throw new \Exception(__('Invalid action selected.'));
            }

            DB::commit();

            Log::info('Lead Payment Policy reviewed', [
                'policy_id' => $policy->id,
                'lead_id' => $policy->lead_id,
                'action' => $action,
                'new_status' => $policy->status,
                'reviewer_id' => $currentUuid,
                'reviewer_name' => $currentUser->name ?? $currentUser->email,
            ]);

            return redirect()->route('admin.accounting.lead-payment-policies.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error reviewing Lead Payment Policy', [
                'policy_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', __('Failed to review policy: :error', ['error' => $e->getMessage()]))->withInput();
        }
    }
        */
    
    /**
    * معالجة مراجعة طلب سياسة الدفع (قبول/رفض/طلب مستندات/طلب مقابلة)
    */
    public function submitReview(Request $request, $id)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
            abort(403, __('You are not authorized to access this page.'));
        }
        
        // ✅ Validation
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'action' => 'required|in:approve,reject,require_documents,require_interview,mark_requirements_met,mark_requirements_not_met',
            'review_notes' => 'nullable|string|max:2000',
            'followup_date' => 'nullable|date|after:now|required_if:action,require_documents,require_interview',
            'rejection_reason' => 'nullable|string|max:1000|required_if:action,reject',
            'override_policy' => 'nullable|boolean',
        ], [
            'action.required' => __('يرجى اختيار إجراء للمراجعة.'),
            'followup_date.required_if' => __('يرجى تحديد تاريخ المتابعة عند طلب مستندات أو مقابلة.'),
            'rejection_reason.required_if' => __('يرجى ذكر سبب الرفض.'),
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        DB::beginTransaction();
        try {
            $policy = LeadPaymentPolicy::findOrFail($id);
            $currentUser = Auth::guard('admin')->user();
            $currentUuid = $currentUser->uuid;
            
            // 🔐 تحقق إضافي: لا يمكن تعديل سياسة معتمدة إلا بصلاحية خاصة
            if ($policy->isApproved() && !$request->boolean('override_policy')) {
                if (!$currentUser->can('override_approved_payment_policy')) {
                    throw new \Exception(__('Cannot modify an approved policy without override permission.'));
                }
            }
            
            $action = $request->action;
            $message = '';
            
            switch ($action) {
                case 'approve':
                    // ✅ الموافقة على السياسة
                    $policy->approve($currentUuid);
                    $policy->policy_notes = $request->review_notes ?? $policy->policy_notes;
                    $policy->save();
                    
                    // 🔄 تحديث حالة الليد إذا كانت النتيجة confirmed
                    if ($policy->outcome === 'confirmed' && $policy->lead->status !== 'confirmed') {
                        $policy->lead->update(['status' => 'confirmed']);
                    }
                    
                    // ✅ إذا كانت السياسة تحتوي على منحة، قم بإنشاء طلب المنحة تلقائياً
                    if ($policy->paymentPolicy->policy_type === 'scholarship' && $policy->paymentPolicy->scholarship_program_id) {
                        $existingApplication = ScholarshipApplication::where('lead_id', $policy->lead_id)
                            ->where('scholarship_program_id', $policy->paymentPolicy->scholarship_program_id)
                            ->first();
                        if (!$existingApplication) {
                            ScholarshipApplication::create([
                                'id' => (string) Str::uuid(),
                                'lead_id' => $policy->lead_id,
                                'scholarship_program_id' => $policy->paymentPolicy->scholarship_program_id,
                                'reason' => __('Approved via payment policy review'),
                                'status' => 'approved',
                                'granted_percent' => $policy->paymentPolicy->scholarship_percent,
                                'approved_at' => now(),
                                'reviewed_by' => $currentUuid,
                            ]);
                        }
                    }
                    
                    $message = __('Policy approved successfully! The lead can now proceed with enrollment.');
                    $this->sendPolicyReviewNotification($policy, 'approved', $currentUser);
                    break;
                    
                case 'reject':
                    // ❌ رفض السياسة
                    $policy->reject($currentUuid);
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n" : '') .
                        __('Rejection Reason: ') . ($request->rejection_reason ?? __('No reason provided.'));
                    $policy->save();
                    $message = __('Policy rejected successfully. The sales agent will be notified.');
                    $this->sendPolicyReviewNotification($policy, 'rejected', $currentUser, $request->rejection_reason);
                    break;
                    
                case 'require_documents':
                    // 📄 طلب مستندات إضافية
                    $policy->updateStatus('pending_admin_review', $currentUuid);
                    $policy->requirement_documents = true;
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n" : '') .
                        __('Additional Documents Required: ') . ($request->review_notes ?? __('Please provide the required documents.'));
                    $policy->policy_followup_date = $request->followup_date;
                    $policy->save();
                    $message = __('Additional documents requested. The sales agent will be notified to upload them.');
                    $this->sendPolicyReviewNotification($policy, 'documents_required', $currentUser, $request->review_notes);
                    break;
                    
                case 'require_interview':
                    // 🎤 طلب مقابلة
                    $policy->updateStatus('pending_admin_review', $currentUuid);
                    $policy->requirement_interview = true;
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n" : '') .
                        __('Interview Required: ') . ($request->review_notes ?? __('Please schedule an interview with the lead.'));
                    $policy->policy_followup_date = $request->followup_date;
                    $policy->save();
                    $message = __('Interview requested. Please coordinate with the sales agent to schedule it.');
                    $this->sendPolicyReviewNotification($policy, 'interview_required', $currentUser, $request->review_notes);
                    break;
                    
                case 'mark_requirements_met':
                    // ✅ تأكيد استيفاء المتطلبات
                    $policy->updateStatus('requirements_met', $currentUuid);
                    $policy->policy_notes = $request->review_notes ?? $policy->policy_notes;
                    $policy->save();
                    $message = __('Requirements marked as met. The lead can proceed with enrollment.');
                    break;
                    
                case 'mark_requirements_not_met':
                    // ❌ تأكيد عدم استيفاء المتطلبات
                    $policy->updateStatus('requirements_not_met', $currentUuid);
                    $policy->policy_notes = ($request->review_notes ? $request->review_notes . "\n" : '') .
                        __('Reason: ') . ($request->review_notes ?? __('Requirements not satisfied.'));
                    $policy->save();
                    $message = __('Requirements marked as not met. The sales agent will be notified.');
                    $this->sendPolicyReviewNotification($policy, 'requirements_not_met', $currentUser, $request->review_notes);
                    break;
                    
                default:
                    throw new \Exception(__('Invalid action selected.'));
            }
            
            DB::commit();
            Log::info('Lead Payment Policy reviewed', [
                'policy_id' => $policy->id,
                'lead_id' => $policy->lead_id,
                'action' => $action,
                'new_status' => $policy->status,
                'reviewer_id' => $currentUuid,
                'reviewer_name' => $currentUser->name ?? $currentUser->email,
            ]);
            
            return redirect()->route('admin.accounting.lead-payment-policies.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error reviewing Lead Payment Policy', [
                'policy_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', __('Failed to review policy: :error', ['error' => $e->getMessage()]))->withInput();
        }
    }
    /**
     * تحديث ملاحظات أو تاريخ المتابعة فقط (بدون تغيير الحالة)
     */
    public function updateNotes(Request $request, $id)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
            abort(403, __('You are not authorized to access this page.'));
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'policy_notes' => 'nullable|string|max:2000',
            'policy_followup_date' => 'nullable|date|after:now',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $policy = LeadPaymentPolicy::findOrFail($id);
        
        $policy->update([
            'policy_notes' => $request->policy_notes ?? $policy->policy_notes,
            'policy_followup_date' => $request->policy_followup_date ?? $policy->policy_followup_date,
        ]);

        Log::info('Lead Payment Policy notes updated', [
            'policy_id' => $policy->id,
            'updated_by' => Auth::guard('admin')->user()->uuid,
        ]);

        return back()->with('success', __('Notes updated successfully!'));
    }

    /**
     * إعادة تعيين حالة السياسة إلى "قيد المراجعة" (للوكيل لإعادة التقديم)
     */
    public function resetToPending($id)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
            abort(403, __('You are not authorized to access this page.'));
        }

        $policy = LeadPaymentPolicy::findOrFail($id);

        // 🔐 لا يمكن إعادة تعيين سياسة معتمدة إلا بصلاحية خاصة
        if ($policy->isApproved() && !Auth::guard('admin')->user()->can('override_approved_payment_policy')) {
            return back()->with('error', __('Cannot reset an approved policy without override permission.'));
        }

        $policy->update([
            'status' => 'pending_admin_review',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        Log::info('Lead Payment Policy reset to pending', [
            'policy_id' => $policy->id,
            'reset_by' => Auth::guard('admin')->user()->uuid,
        ]);

        // 📧 إرسال إشعار للوكيل
        $this->sendPolicyReviewNotification($policy, 'reset_to_pending', Auth::guard('admin')->user());

        return back()->with('success', __('Policy reset to pending review. The sales agent can now resubmit.'));
    }

    /**
     * حذف طلب سياسة دفع (للمسؤولين فقط)
     */
    public function destroy($id)
    {
        // 🔐 التحقق من الصلاحية العالية
        if (!Auth::guard('admin')->user()->can('delete_lead_payment_policies')) {
            abort(403, __('You are not authorized to delete payment policies.'));
        }

        $policy = LeadPaymentPolicy::findOrFail($id);

        // 🔐 لا يمكن حذف سياسة معتمدة
        if ($policy->isApproved()) {
            return back()->with('error', __('Cannot delete an approved payment policy.'));
        }

        $leadId = $policy->lead_id;
        $policy->delete();

        Log::info('Lead Payment Policy deleted', [
            'policy_id' => $id,
            'lead_id' => $leadId,
            'deleted_by' => Auth::guard('admin')->user()->uuid,
        ]);

        return redirect()->route('admin.accounting.lead-payment-policies.index')
            ->with('success', __('Payment policy request deleted successfully!'));
    }

    /**
     * تصدير التقارير لـ Excel/CSV
     */
    public function export(Request $request)
    {
        // 🔐 التحقق من الصلاحية
        if (!Auth::guard('admin')->user()->can('export_lead_payment_policies')) {
            abort(403, __('You are not authorized to export reports.'));
        }

        $query = LeadPaymentPolicy::with([
            'lead:id,full_name,phone,email',
            'paymentPolicy:id,name_en,policy_type,scholarship_percent',
            'agent:uuid,name',
        ]);

        // تطبيق نفس فلاتر index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $policies = $query->get();

        // تحضير البيانات للتصدير
        $data = $policies->map(function($p) {
            return [
                'ID' => $p->id,
                'Lead Name' => $p->lead->full_name ?? 'N/A',
                'Lead Phone' => $p->lead->phone ?? 'N/A',
                'Lead Email' => $p->lead->email ?? 'N/A',
                'Policy Name' => $p->paymentPolicy->name_en ?? 'N/A',
                'Policy Type' => __($p->paymentPolicy->policy_type),
                'Scholarship %' => $p->paymentPolicy->scholarship_percent ?? 0,
                'Agent Name' => $p->agent->name ?? 'N/A',
                'Outcome' => __($p->outcome),
                'Status' => __($p->status),
                'Requires Documents' => $p->requirement_documents ? 'Yes' : 'No',
                'Requires Interview' => $p->requirement_interview ? 'Yes' : 'No',
                'Follow-up Date' => $p->policy_followup_date?->format('Y-m-d H:i') ?? 'N/A',
                'Reviewed By' => $p->reviewer?->name ?? 'N/A',
                'Reviewed At' => $p->reviewed_at?->format('Y-m-d H:i') ?? 'N/A',
                'Created At' => $p->created_at->format('Y-m-d H:i'),
                'Notes' => strip_tags($p->policy_notes ?? ''),
            ];
        });

        // تصدير CSV
        $filename = 'lead_payment_policies_' . date('Y-m-d_H-i') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0",
        ];

        $columns = array_keys($data->first() ?? []);
        
        $callback = function() use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for UTF-8
            fputcsv($file, $columns);
            
            foreach ($data as $row) {
                fputcsv($file, array_values($row));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API: Get policy stats for dashboard
     */
    /**
 * API: Get policy stats for dashboard
 */
public function apiStats()
{
    // 🔐 التحقق من الصلاحية
    if (!Auth::guard('admin')->user()->can('accept_lead_payment_policy')) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $stats = Cache::remember('lead_payment_policy_stats', 300, function() {
        // ✅ حساب approval_rate بشكل منفصل (خارج المصفوفة)
        $totalReviewed = LeadPaymentPolicy::whereIn('status', ['approved', 'rejected'])->count();
        $approvedCount = LeadPaymentPolicy::approved()->count();
        $approvalRate = $totalReviewed > 0 ? round(($approvedCount / $totalReviewed) * 100, 2) : 0;

        return [
            'total' => LeadPaymentPolicy::count(),
            'pending' => LeadPaymentPolicy::pendingReview()->count(),
            'approved' => LeadPaymentPolicy::approved()->count(),
            'rejected' => LeadPaymentPolicy::rejected()->count(),
            'requires_followup' => LeadPaymentPolicy::requiresFollowup()->count(),
            'today_pending' => LeadPaymentPolicy::pendingReview()
                ->whereDate('created_at', today())->count(),
            'approval_rate' => $approvalRate, // ✅ استخدام المتغير بدلاً من الدالة
        ];
    });

    return response()->json(['success' => true, 'data' => $stats]);
}

    // ==================== Helper Methods ====================

    /**
     * الحصول على إحصائيات سياسات الدفع
     */
    private function getPolicyStats()
    {
        return Cache::remember('lead_payment_policy_dashboard_stats', 300, function() {
            return [
                'total' => LeadPaymentPolicy::count(),
                'pending' => LeadPaymentPolicy::pendingReview()->count(),
                'approved' => LeadPaymentPolicy::approved()->count(),
                'rejected' => LeadPaymentPolicy::rejected()->count(),
                'requirements_met' => LeadPaymentPolicy::where('status', 'requirements_met')->count(),
                'requirements_not_met' => LeadPaymentPolicy::where('status', 'requirements_not_met')->count(),
                'requires_followup' => LeadPaymentPolicy::requiresFollowup()->count(),
                'today_pending' => LeadPaymentPolicy::pendingReview()
                    ->whereDate('created_at', today())->count(),
                'scholarship_pending' => LeadPaymentPolicy::pendingReview()
                    ->whereHas('paymentPolicy', fn($q) => $q->where('policy_type', 'scholarship'))->count(),
                'installment_pending' => LeadPaymentPolicy::pendingReview()
                    ->whereHas('paymentPolicy', fn($q) => $q->where('policy_type', 'installment_plan'))->count(),
            ];
        });
    }

    /**
     * إرسال إشعار للوكيل حول نتيجة مراجعة السياسة
     */
    private function sendPolicyReviewNotification(LeadPaymentPolicy $policy, string $action, Admin $reviewer, ?string $customMessage = null)
    {
        try {
            $agent = $policy->agent;
            if (!$agent) return;

            // 📧 هنا يمكن استخدام Laravel Notifications
            // مثال: $agent->notify(new LeadPaymentPolicyReviewed($policy, $action, $reviewer, $customMessage));
            
            Log::info('Policy review notification sent', [
                'policy_id' => $policy->id,
                'agent_uuid' => $agent->uuid,
                'action' => $action,
                'reviewer_uuid' => $reviewer->uuid,
            ]);

            // 📱 إرسال إشعار WhatsApp إذا كان مفعلاً
            if (config('services.whatsapp.enabled') && $agent->phone) {
                // $this->sendWhatsAppNotification($agent->phone, $policy, $action, $customMessage);
            }

        } catch (\Exception $e) {
            Log::error('Failed to send policy review notification', [
                'policy_id' => $policy->id,
                'error' => $e->getMessage(),
            ]);
            // لا نوقف العملية إذا فشل الإشعار
        }
    }

    /**
     * إرسال إشعار WhatsApp (مثال)
     */
    private function sendWhatsAppNotification(string $phone, LeadPaymentPolicy $policy, string $action, ?string $customMessage = null)
    {
        // 🔗 تكامل مع WhatsApp API (Twilio, Meta, etc.)
        // هذا مجرد مثال - يجب تعديله حسب مزود الخدمة
        $messages = [
            'approved' => "✅ تم الموافقة على سياسة الدفع الخاصة بالعميل {$policy->lead->full_name}\nالسياسة: {$policy->paymentPolicy->name_en}\nيمكنك الآن متابعة إجراءات التسجيل.",
            'rejected' => "❌ تم رفض سياسة الدفع الخاصة بالعميل {$policy->lead->full_name}\nالسياسة: {$policy->paymentPolicy->name_en}\nيرجى مراجعة الملاحظات.",
            'documents_required' => "📄 مطلوب مستندات إضافية للعميل {$policy->lead->full_name}\n{$customMessage}\nيرجى رفع المستندات من لوحة التحكم.",
            'interview_required' => "🎤 مطلوب مقابلة للعميل {$policy->lead->full_name}\n{$customMessage}\nيرجى تنسيق موعد المقابلة.",
            'reset_to_pending' => "🔄 تم إعادة طلب سياسة الدفع للعميل {$policy->lead->full_name} للمراجعة\nيرجى مراجعة الملاحظات وإعادة التقديم.",
        ];

        $message = $messages[$action] ?? "📢 تحديث على سياسة الدفع للعميل {$policy->lead->full_name}\n{$customMessage}";

        // 📡 إرسال الطلب لـ WhatsApp API
        // $response = Http::post(config('services.whatsapp.api_url'), [
        //     'to' => $phone,
        //     'message' => $message,
        // ]);
        
        Log::info('WhatsApp notification prepared', [
            'phone' => $phone,
            'action' => $action,
            'policy_id' => $policy->id,
        ]);
    }
}