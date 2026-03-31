<?php

namespace App\Http\Controllers\Admin\Accounting\Scholarships;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScholarshipApplication;
use App\Models\ScholarshipProgram;
use App\Models\Lead;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class ScholarshipApplicationController extends Controller
{
    /**
     * عرض جميع طلبات المنح
     */
    public function index(Request $request)
    {
        $query = ScholarshipApplication::with(['lead', 'program', 'reviewer'])
            ->orderBy('created_at', 'desc');

        // تصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // تصفية حسب برنامج المنحة
        if ($request->filled('program_id')) {
            $query->where('scholarship_program_id', $request->program_id);
        }

        // تصفية حسب الـ Lead
        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }

        // بحث باسم الطالب أو البريد أو الهاتف
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        $applications = $query->paginate(15);
        $stats = $this->getApplicationStats();
        $programs = ScholarshipProgram::active()->get();

        return view('Admin.AdminControl.Accounting.Scholarships.Applications.index', compact('applications', 'stats', 'programs'));
    }

    /**
     * عرض تفاصيل طلب منحة
     */
    public function show($id)
    {
        $application = ScholarshipApplication::with([
            'lead', 
            'program', 
            'reviewer',
            'lead.documents' // لو في جدول documents للـ Lead
        ])->findOrFail($id);

        // جلب الطلبات الأخرى لنفس الطالب للمقارنة
        $otherApplications = ScholarshipApplication::where('lead_id', $application->lead_id)
            ->where('id', '!=', $application->id)
            ->with('program')
            ->get();

        return view('Admin.AdminControl.Accounting.Scholarships.Applications.show', compact('application', 'otherApplications'));
    }

    /**
     * عرض نموذج مراجعة الطلب
     */
    public function review($id)
    {
        $application = ScholarshipApplication::with(['lead', 'program'])->findOrFail($id);
        
        // التأكد أن الطلب قابل للمراجعة
        if (!in_array($application->status, ['pending', 'documents_required'])) {
            return back()->with('error', __('This application cannot be reviewed in its current status.'));
        }

        return view('Admin.AdminControl.Accounting.Scholarships.Applications.review', compact('application'));
    }

    /**
     * معالجة مراجعة الطلب (قبول/رفض/طلب مستندات/جدولة مقابلة)
     */
    public function submitReview(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,require_documents,schedule_interview',
            'granted_percent' => 'nullable|numeric|min:0|max:100|required_if:action,approve',
            'rejection_reason' => 'nullable|string|max:1000|required_if:action,reject',
            'note' => 'nullable|string|max:1000',
            'interview_date' => 'nullable|date|required_if:action,schedule_interview|after:today',
        ]);

        DB::beginTransaction();
        
        try {
            $application = ScholarshipApplication::with('program')->findOrFail($id);
            $admin = auth()->user();

            switch ($request->action) {
                case 'approve':
                    $application->approve(
                        $request->granted_percent,
                        $admin
                    );
                    $message = __('Application approved successfully!');
                    break;

                case 'reject':
                    $application->reject(
                        $request->rejection_reason,
                        $admin
                    );
                    $message = __('Application rejected successfully!');
                    break;

                case 'require_documents':
                    $application->requireDocuments($request->note);
                    $message = __('Additional documents requested successfully!');
                    break;

                case 'schedule_interview':
                    $application->scheduleInterview(
                        $request->interview_date,
                        $admin
                    );
                    $message = __('Interview scheduled successfully!');
                    break;

                default:
                    throw new \Exception(__('Invalid action'));
            }

            DB::commit();

            Log::info('Scholarship application reviewed', [
                'application_id' => $application->id,
                'action' => $request->action,
                'reviewer_id' => $admin->id ?? $admin->uuid
            ]);

            // هنا يمكن إضافة إشعار للطالب
            // $application->lead->notify(new ScholarshipApplicationReviewed($application));

            return redirect()->route('admin.accounting.scholarships.applications.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error reviewing scholarship application', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * عرض نموذج إنشاء طلب جديد (من صفحة الـ Lead)
     */
    public function createFromLead($leadId)
    {
        $lead = Lead::findOrFail($leadId);
        $programs = ScholarshipProgram::active()
            ->withAvailableApplications($leadId)
            ->get();

        // التحقق من عدم وجود طلب معلق مسبقاً
        $existingPending = ScholarshipApplication::where('lead_id', $leadId)
            ->whereNotIn('status', ['rejected', 'withdrawn'])
            ->first();

        if ($existingPending) {
            return back()->with('error', __('This lead already has a pending scholarship application.'));
        }

        return view('Admin.AdminControl.Accounting.Scholarships.Applications.create', compact('lead', 'programs'));
    }

    /**
     * حفظ طلب منحة جديد
     */
    public function storeFromLead(Request $request, $leadId)
    {
        $request->validate([
            'scholarship_program_id' => 'required|exists:scholarship_programs,id',
            'reason' => 'required|string|max:1000',
            'submitted_data' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        DB::beginTransaction();
        
        try {
            $lead = Lead::findOrFail($leadId);
            $program = ScholarshipProgram::findOrFail($request->scholarship_program_id);

            // التحقق من الأهلية (اختياري)
            $studentData = $request->submitted_data ?? [];
            if (!$program->isEligible($studentData)) {
                // يمكن إظهار تحذير أو منع التقديم حسب السياسة
                // return back()->with('error', __('The student does not meet the eligibility criteria for this program.'));
            }

            // منع التكرار
            $exists = ScholarshipApplication::where('lead_id', $leadId)
                ->where('scholarship_program_id', $request->scholarship_program_id)
                ->whereNotIn('status', ['rejected', 'withdrawn'])
                ->exists();

            if ($exists) {
                throw new \Exception(__('You already have a pending application for this program.'));
            }

            $application = ScholarshipApplication::create([
                'lead_id' => $leadId,
                'scholarship_program_id' => $request->scholarship_program_id,
                'reason' => $request->reason,
                'submitted_data' => $studentData,
                'status' => 'pending',
            ]);

            // رفع المستندات المرفقة (لو في)
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('scholarship-applications/' . $application->id, 'public');
                    // هنا يمكن إنشاء سجل في جدول application_documents لو موجود
                    // ApplicationDocument::create([...]);
                }
            }

            DB::commit();

            Log::info('Scholarship application created', [
                'application_id' => $application->id,
                'lead_id' => $leadId,
                'program_id' => $request->scholarship_program_id
            ]);

            return redirect()->route('admin.accounting.scholarships.applications.index')
                ->with('success', __('Scholarship application submitted successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating scholarship application', [
                'lead_id' => $leadId,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * تحديث بيانات طلب موجود (من قبل الطالب أو المسؤول)
     */
    public function update(Request $request, $id)
    {
        $application = ScholarshipApplication::findOrFail($id);

        // التأكد أن الطلب قابل للتعديل
        if (!$application->canBeModified()) {
            return back()->with('error', __('This application cannot be modified in its current status.'));
        }

        $request->validate([
            'reason' => 'nullable|string|max:1000',
            'submitted_data' => 'nullable|array',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        DB::beginTransaction();
        
        try {
            $application->update([
                'reason' => $request->reason ?? $application->reason,
                'submitted_data' => $request->submitted_data ?? $application->submitted_data,
            ]);

            // رفع مستندات جديدة
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('scholarship-applications/' . $application->id, 'public');
                    // ApplicationDocument::create([...]);
                }
            }

            DB::commit();

            Log::info('Scholarship application updated', ['application_id' => $application->id]);

            return back()->with('success', __('Application updated successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating scholarship application', ['error' => $e->getMessage()]);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * سحب طلب المنحة (من قبل الطالب)
     */
    public function withdraw($id)
    {
        $application = ScholarshipApplication::findOrFail($id);

        // فقط الطالب أو المسؤول يمكنه السحب
        if (!auth()->user()->can('update', $application) && $application->lead_id !== auth()->user()->lead?->id) {
            abort(403);
        }

        // فقط الطلبات المعلقة أو التي تحتاج مستندات يمكن سحبها
        if (!in_array($application->status, ['pending', 'documents_required'])) {
            return back()->with('error', __('Cannot withdraw application in current status.'));
        }

        $application->update(['status' => 'withdrawn']);

        Log::info('Scholarship application withdrawn', ['application_id' => $application->id]);

        return back()->with('success', __('Application withdrawn successfully!'));
    }

    /**
     * حذف طلب (للمسؤولين فقط)
     */
    public function destroy($id)
    {
        $application = ScholarshipApplication::findOrFail($id);

        // حذف المستندات المرتبطة (لو في)
        // $application->documents()->delete();
        // Storage::deleteDirectory('scholarship-applications/' . $application->id);

        $application->delete(); // Soft delete

        Log::info('Scholarship application deleted', ['application_id' => $application->id]);

        return redirect()->route('admin.accounting.scholarships.applications.index')
            ->with('success', __('Application deleted successfully!'));
    }

    /**
     * تحميل مستند مرفق
     */
    public function downloadDocument($applicationId, $documentName)
    {
        $application = ScholarshipApplication::findOrFail($applicationId);
        $path = 'scholarship-applications/' . $application->id . '/' . $documentName;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download($path);
    }

    /**
     * الحصول على إحصائيات طلبات المنح
     */
    private function getApplicationStats()
    {
        return Cache::remember('scholarship_application_stats', 300, function() {
            return [
                'total' => ScholarshipApplication::count(),
                'pending' => ScholarshipApplication::where('status', 'pending')->count(),
                'approved' => ScholarshipApplication::where('status', 'approved')->count(),
                'rejected' => ScholarshipApplication::where('status', 'rejected')->count(),
                'interview_scheduled' => ScholarshipApplication::where('status', 'interview_scheduled')->count(),
                'documents_required' => ScholarshipApplication::where('status', 'documents_required')->count(),
                'withdrawn' => ScholarshipApplication::where('status', 'withdrawn')->count(),
                'total_granted_amount' => ScholarshipApplication::approved()
                    ->selectRaw('SUM(granted_percent) as total')
                    ->value('total') ?? 0,
            ];
        });
    }

    /**
     * تقرير طلبات المنح
     */
    public function report(Request $request)
    {
        $query = ScholarshipApplication::with(['lead', 'program']);

        // تصفية حسب الفترة
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // تصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // تصفية حسب البرنامج
        if ($request->filled('program_id')) {
            $query->where('scholarship_program_id', $request->program_id);
        }

        $applications = $query->get();

        $report = [
            'total_applications' => $applications->count(),
            'approved_count' => $applications->where('status', 'approved')->count(),
            'rejected_count' => $applications->where('status', 'rejected')->count(),
            'approval_rate' => $applications->count() > 0 
                ? round(($applications->where('status', 'approved')->count() / $applications->count()) * 100, 2) 
                : 0,
            'by_program' => $applications->groupBy('program.name')->map->count(),
            'by_status' => $applications->groupBy('status')->map->count(),
            'average_granted_percent' => $applications->where('status', 'approved')
                ->avg('granted_percent') ?? 0,
        ];

        return view('Admin.AdminControl.Accounting.Scholarships.Applications.report', compact('report', 'applications'));
    }
}