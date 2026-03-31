<?php

namespace App\Http\Controllers\Admin\Accounting\leadsEnrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FinancialAssessment;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\FinancialDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FinancialAssessmentController extends Controller
{
    /**
     * عرض جميع التقييمات
     */
    public function index(Request $request)
    {
        $query = FinancialAssessment::with(['lead', 'reviewer'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }

        if ($request->filled('reviewed_by')) {
            $query->where('reviewed_by', $request->reviewed_by);
        }

        $assessments = $query->paginate(15);
        $stats = $this->getAssessmentStats();

        return view('Admin.AdminControl.Accounting.Finance.FinancialAssessments.index', compact('assessments', 'stats'));
    }

    /**
     * إنشاء تقييم جديد لليد
     */
    public function create($leadId)
    {
        $lead = Lead::findOrFail($leadId);
        
        // التحقق من عدم وجود تقييم مسبق
        $existing = FinancialAssessment::where('lead_id', $leadId)->first();
        if ($existing) {
            return back()->with('error', __('This lead already has a financial assessment.'));
        }

        return view('Admin.AdminControl.Accounting.Finance.FinancialAssessments.create', compact('lead'));
    }

    /**
     * حفظ التقييم الجديد
     */
    public function store(Request $request, $leadId)
    {
        $request->validate([
            'notes' => 'nullable|string|max:2000',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        DB::beginTransaction();
        
        try {
            $assessment = FinancialAssessment::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'lead_id' => $leadId,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            // رفع المستندات
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $file) {
                    $path = $file->store('financial-assessments/' . $assessment->id, 'public');
                    
                    FinancialDocument::create([
                        'id' => \Illuminate\Support\Str::uuid(),
                        'assessment_id' => $assessment->id,
                        'document_type' => $request->document_types[$index] ?? 'other',
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }
            }

            DB::commit();

            Log::info('Financial assessment created', ['assessment_id' => $assessment->id]);

            return redirect()->route('admin.finance.financial-assessments.index')
                ->with('success', __('Financial assessment created successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * عرض تفاصيل التقييم
     */
    public function show($id)
    {
        $assessment = FinancialAssessment::with(['lead', 'reviewer', 'documents'])->findOrFail($id);
        return view('Admin.AdminControl.Accounting.Finance.FinancialAssessments.show', compact('assessment'));
    }

    /**
     * عرض نموذج المراجعة
     */
    public function review($id)
    {
        $assessment = FinancialAssessment::with(['lead', 'documents'])->findOrFail($id);
        return view('Admin.AdminControl.Accounting.Finance.FinancialAssessments.review', compact('assessment'));
    }

    /**
     * مراجعة التقييم
     */
    public function submitReview(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:under_review,approved,rejected',
            'notes' => 'nullable|string|max:2000',
        ]);

        DB::beginTransaction();
        
        try {
            $assessment = FinancialAssessment::findOrFail($id);
            
            // تحديث حالة التقييم
            $assessment->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'reviewed_by' => auth()->id(),
            ]);

            DB::commit();

            Log::info('Financial assessment reviewed', [
                'assessment_id' => $id,
                'status' => $request->status,
                'reviewer_id' => auth()->id()
            ]);

            return redirect()->route('admin.finance.financial-assessments.index')
                ->with('success', __('Financial assessment reviewed successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * حذف التقييم
     */
    public function destroy($id)
    {
        $assessment = FinancialAssessment::findOrFail($id);
        
        // حذف المستندات المرتبطة
        foreach ($assessment->documents as $document) {
            Storage::disk('public')->delete($document->file_path);
            $document->delete();
        }

        $assessment->delete();

        Log::info('Financial assessment deleted', ['assessment_id' => $id]);

        return redirect()->route('admin.finance.financial-assessments.index')
            ->with('success', __('Financial assessment deleted successfully!'));
    }

    /**
     * تحميل مستند
     */
    public function downloadDocument($documentId)
    {
        $document = FinancialDocument::findOrFail($documentId);
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    /**
     * حذف مستند
     */
    public function deleteDocument($documentId)
    {
        $document = FinancialDocument::findOrFail($documentId);
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', __('Document deleted successfully!'));
    }

    /**
     * الحصول على إحصائيات التقييمات
     */
    private function getAssessmentStats()
    {
        return [
            'total' => FinancialAssessment::count(),
            'pending' => FinancialAssessment::where('status', 'pending')->count(),
            'under_review' => FinancialAssessment::where('status', 'under_review')->count(),
            'approved' => FinancialAssessment::where('status', 'approved')->count(),
            'rejected' => FinancialAssessment::where('status', 'rejected')->count(),
        ];
    }
}