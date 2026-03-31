<?php

namespace App\Http\Controllers\Admin\Accounting\Scholarships;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScholarshipProgram;
use App\Models\ScholarshipApplication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ScholarshipProgramController extends Controller
{ 

    /**
     * عرض نموذج إنشاء برنامج جديد
     */
    public function create()
    {
        return view('Admin.AdminControl.Accounting.Scholarships.Programs.create');
    }

    /**
     * حفظ برنامج جديد
     */
    public function store(Request $request)
{
    // ✅ تحويل JSON string إلى array قبل الـ Validation
    if ($request->filled('eligibility_criteria') && is_string($request->eligibility_criteria)) {
        $decoded = json_decode($request->eligibility_criteria, true);
        $request->merge(['eligibility_criteria' => $decoded ?? []]);
    }
    
    $request->validate([
        'name_ar' => 'required|string|max:255',
        'name_en' => 'required|string|max:255',
        'code' => 'required|string|max:100|unique:scholarship_programs,code',
        'description_ar' => 'nullable|string|max:1000',
        'description_en' => 'nullable|string|max:1000',
        'max_discount_percent' => 'required|numeric|min:0|max:100',
        'is_active' => 'boolean',
        'requires_documents' => 'boolean',
        'requires_interview' => 'boolean',
        'eligibility_criteria' => 'nullable|array', // ✅ الآن هيشتغل
    ]);

    DB::beginTransaction();
    
    try {
        $program = ScholarshipProgram::create([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'code' => $request->code,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'max_discount_percent' => $request->max_discount_percent,
            'is_active' => $request->boolean('is_active'),
            'requires_documents' => $request->boolean('requires_documents'),
            'requires_interview' => $request->boolean('requires_interview'),
            'eligibility_criteria' => $request->eligibility_criteria ?? null,
        ]);

        DB::commit();

        Log::info('Scholarship program created', ['program_id' => $program->id, 'code' => $program->code]);

        return redirect()->route('accounting.scholarships.programs.index')
            ->with('success', __('Scholarship program created successfully!'));

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating scholarship program', [
            'error' => $e->getMessage(),
            'input' => $request->all()
        ]);
        return back()->with('error', $e->getMessage())->withInput();
    }
}
 

    /**
     * عرض نموذج تعديل برنامج
     */
    public function edit($id)
    {
        $program = ScholarshipProgram::findOrFail($id);
        return view('Admin.AdminControl.Accounting.Scholarships.Programs.edit', compact('program'));
    }

    /**
     * تحديث برنامج
     */
    public function update(Request $request, $id)
{
    $program = ScholarshipProgram::findOrFail($id);

    // ✅ تحويل JSON string إلى array قبل الـ Validation
    if ($request->filled('eligibility_criteria') && is_string($request->eligibility_criteria)) {
        $decoded = json_decode($request->eligibility_criteria, true);
        $request->merge(['eligibility_criteria' => $decoded ?? []]);
    }

    $request->validate([
        'name_ar' => 'required|string|max:255',
        'name_en' => 'required|string|max:255',
        'code' => 'required|string|max:100|unique:scholarship_programs,code,'.$program->id,
        'description_ar' => 'nullable|string|max:1000',
        'description_en' => 'nullable|string|max:1000',
        'max_discount_percent' => 'required|numeric|min:0|max:100',
        'is_active' => 'boolean',
        'requires_documents' => 'boolean',
        'requires_interview' => 'boolean',
        'eligibility_criteria' => 'nullable|array',
    ]);

    DB::beginTransaction();
    
    try {
        $program->update([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'code' => $request->code,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'max_discount_percent' => $request->max_discount_percent,
            'is_active' => $request->boolean('is_active'),
            'requires_documents' => $request->boolean('requires_documents'),
            'requires_interview' => $request->boolean('requires_interview'),
            'eligibility_criteria' => $request->eligibility_criteria ?? null,
        ]);

        DB::commit();

        Log::info('Scholarship program updated', ['program_id' => $program->id]);

        return redirect()->route('accounting.scholarships.programs.index')
            ->with('success', __('Scholarship program updated successfully!'));

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating scholarship program', ['error' => $e->getMessage()]);
        return back()->with('error', $e->getMessage())->withInput();
    }
}
    /**
     * عرض جميع برامج المنح
     */
    public function index(Request $request)
    {
        $query = ScholarshipProgram::orderBy('created_at', 'desc');

        // تصفية حسب النشاط
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // تصفية حسب نوع المتطلبات
        if ($request->filled('requires_documents')) {
            $query->where('requires_documents', $request->requires_documents);
        }

        if ($request->filled('requires_interview')) {
            $query->where('requires_interview', $request->requires_interview);
        }

        // بحث بالاسم أو الكود
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name_ar', 'like', "%{$searchTerm}%")
                  ->orWhere('name_en', 'like', "%{$searchTerm}%")
                  ->orWhere('code', 'like', "%{$searchTerm}%");
            });
        }

        $programs = $query->paginate(15);
        $stats = $this->getProgramStats();

        return view('Admin.AdminControl.Accounting.Scholarships.Programs.index', compact('programs', 'stats'));
    }

    /**
     * عرض تفاصيل برنامج
     */
    public function show($id)
    {
        $program = ScholarshipProgram::withCount([
            'applications as total_applications',
            'applications as approved_applications' => fn($q) => $q->where('status', 'approved'),
            'applications as pending_applications' => fn($q) => $q->where('status', 'pending'),
        ])->findOrFail($id);

        $recentApplications = $program->applications()
            ->with('lead', 'reviewer')
            ->latest()
            ->take(10)
            ->get();

        return view('Admin.AdminControl.Accounting.Scholarships.Programs.show', compact('program', 'recentApplications'));
    }
 
    /**
     * تفعيل/إيقاف برنامج
     */
    public function toggleStatus($id)
    {
        $program = ScholarshipProgram::findOrFail($id);
        $program->update(['is_active' => !$program->is_active]);

        Log::info('Scholarship program status toggled', [
            'program_id' => $program->id,
            'is_active' => $program->is_active
        ]);

        return back()->with('success', __('Program status updated successfully!'));
    }

    /**
     * حذف برنامج
     */
    public function destroy($id)
    {
        $program = ScholarshipProgram::findOrFail($id);

        // التحقق من عدم وجود طلبات مرتبطة
        if ($program->applications()->count() > 0) {
            return back()->with('error', __('Cannot delete program with existing applications.'));
        }

        // التحقق من عدم استخدام البرنامج في سياسات دفع
        if ($program->paymentPolicies()->count() > 0) {
            return back()->with('error', __('Cannot delete program that is used in payment policies.'));
        }

        $program->delete();

        Log::info('Scholarship program deleted', ['program_id' => $program->id]);

        return redirect()->route('accounting.scholarships.programs.index')
            ->with('success', __('Scholarship program deleted successfully!'));
    }

    /**
     * الحصول على إحصائيات برامج المنح
     */
    private function getProgramStats()
{
    // ✅ استخدام \Cache بدلاً من Cache
    return \Cache::remember('scholarship_program_stats', 60, function() {
        $programs = ScholarshipProgram::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive,
            SUM(CASE WHEN requires_documents = 1 THEN 1 ELSE 0 END) as requires_documents,
            SUM(CASE WHEN requires_interview = 1 THEN 1 ELSE 0 END) as requires_interview
        ')->first();

        $applications = ScholarshipApplication::selectRaw('
            COUNT(*) as total_applications,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_applications
        ')->first();

        return [
            'total' => $programs->total ?? 0,
            'active' => $programs->active ?? 0,
            'inactive' => $programs->inactive ?? 0,
            'requires_documents' => $programs->requires_documents ?? 0,
            'requires_interview' => $programs->requires_interview ?? 0,
            'total_applications' => $applications->total_applications ?? 0,
            'pending_applications' => $applications->pending_applications ?? 0,
        ];
    });
}

    /**
     * تصدير برامج المنح لـ Excel
     */
    public function export(Request $request)
    {
        $programs = ScholarshipProgram::with('applications')->get();
        
        // هنا يمكن استخدام Laravel Excel أو أي مكتبة أخرى
        // مثال مبسط:
        $data = $programs->map(function($program) {
            return [
                'Code' => $program->code,
                'Name (AR)' => $program->name_ar,
                'Name (EN)' => $program->name_en,
                'Max Discount' => $program->max_discount_percent . '%',
                'Active' => $program->is_active ? 'Yes' : 'No',
                'Requires Documents' => $program->requires_documents ? 'Yes' : 'No',
                'Requires Interview' => $program->requires_interview ? 'Yes' : 'No',
                'Total Applications' => $program->applications->count(),
            ];
        });

        return response()->streamDownload(function() use ($data) {
            echo "Code,Name (AR),Name (EN),Max Discount,Active,Requires Documents,Requires Interview,Total Applications\n";
            foreach ($data as $row) {
                echo implode(',', array_map('str_getcsv', $row))."\n";
            }
        }, 'scholarship_programs.csv');
    }
}