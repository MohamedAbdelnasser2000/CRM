<?php

namespace App\Http\Controllers\Admin\SalesManager\Lead;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\LeadSource;
use App\Models\Course;
use App\Models\CourseInstance;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\App;
use App\Notifications\NewLeadAssignedNotification; // ⬅️ أضف هذا في أعلى الملف


class LeadController extends Controller
{
    /**
     * عرض قائمة الليدات النشطة
     */
    public function index(Request $request)
    {
        // بناء الاستعلام الأساسي
        $query = Lead::with(['assignee', 'leadSource', 'preferredCourse'])
            ->active()
            ->orderBy('created_at', 'desc');

        // تصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // تصفية حسب المصدر
        if ($request->filled('source')) {
            $query->where('lead_source_id', $request->source);
        }

        // تصفية حسب الموظف المُعيَّن
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // بحث (إذا كنت تستخدم سكوب search)
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // --- حساب الإحصائيات بناءً على نفس الفلاتر ---
        $statsQuery = clone $query;

        $totalLeads = $statsQuery->count();
        $qualifiedCount = (clone $statsQuery)->where('status', 'qualified')->count();
        $assignedCount = (clone $statsQuery)->whereNotNull('assigned_to')->count();
        $unassignedCount = (clone $statsQuery)->whereNull('assigned_to')->count();

        // تنفيذ الـ pagination للعرض
        $leads = $query->paginate(15);

        // جلب البيانات الثابتة للقوائم المنسدلة
        $leadSources = LeadSource::active()->get();
        $admins = Admin::active()
        ->whereHas('roles.permissions', function ($query) {
            $query->where('slug', 'view_my_leads');
        })
    ->get();

        return view('Admin.AdminControl.SalesManager.leads.index', compact(
            'leads',
            'leadSources',
            'admins',
            'totalLeads',
            'qualifiedCount',
            'assignedCount',
            'unassignedCount'
        ));
    }

    /**
     * عرض نموذج إنشاء ليـد يدوي
     */
    public function create()
    {
        $leadSources = LeadSource::active()->get();
        $courses = Course::active()->get();
        $admins = Admin::active()
            ->withRole('Salse-Agent')
            ->get();

        return view('Admin.AdminControl.SalesManager.leads.create', compact(
            'leadSources', 'courses', 'admins'
        ));
    }

    /**
     * تخزين ليـد جديد (يدوي من لوحة التحكم)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:leads,phone,NULL,id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:leads,email,NULL,id,deleted_at,NULL',
            'lead_source_id' => 'required|exists:lead_sources,id',
            'preferred_course_id' => 'nullable|exists:courses,id',
            'preferred_instance_id' => 'nullable|exists:course_instances,id',
            'assigned_to' => [
                'nullable',
                Rule::exists('admins', 'id')->where(function ($q) {
                    $q->whereIn('id', function ($sub) {
                        $sub->select('admin_id')
                            ->from('admin_role')
                            ->join('roles', 'roles.id', '=', 'admin_role.role_id')
                            ->where('roles.slug', 'Salse-Agent');
                    });
                })
            ],
            'status' => 'required|in:New,Assigned,Un-Assigned,Subscriber',
        ], [
            'phone.unique' => __('This phone number is already registered.'),
            'email.unique' => __('This email is already registered.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            Lead::create([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'university' => $request->university,
                'faculty' => $request->faculty,
                'academic_year' => $request->academic_year,
                'preferred_course_id' => $request->preferred_course_id,
                'preferred_instance_id' => $request->preferred_instance_id,
                'lead_source_id' => $request->lead_source_id,
                'notes' => $request->notes,
                'status' => 'New', 
                'is_active' => true,
                'assigned_to' => $request->assigned_to ?: auth()->id(),
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('sales.manager.leads.index')
                ->with('success', __('Lead created successfully.'));
        } catch (\Exception $e) {
            \Log::error('Error creating lead from admin panel: ' . $e->getMessage());
            return back()->with('error', __('An error occurred. Please try again.'));
        }
    }

    /**
     * عرض تفاصيل ليـد
     */

    public function showDetails(Lead $lead)
{
    $lead->load(['leadSource', 'preferredCourse', 'assignee', 'creator']);
    
    return response()->json($lead);
}

    /**
     * عرض نموذج تعديل ليـد
     */
    public function edit(Lead $lead)
    {
        $leadSources = LeadSource::active()->get();
        $courses = Course::active()->get();
        $admins = Admin::active()
        ->withRole('Salse-Agent')
        ->get();


        return view('Admin.AdminControl.SalesManager.leads.edit', compact(
            'lead', 'leadSources', 'courses', 'admins'
        ));
    }

    /**
     * تحديث ليـد
     */
    public function update(Request $request, Lead $lead)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:leads,phone,' . $lead->id . ',id,deleted_at,NULL',
            'email' => 'nullable|email|max:255|unique:leads,email,' . $lead->id . ',id,deleted_at,NULL',
            'lead_source_id' => 'required|exists:lead_sources,id',
            'preferred_course_id' => 'nullable|exists:courses,id',
            'preferred_instance_id' => 'nullable|exists:course_instances,id',
            'assigned_to' => [
                'nullable',
                Rule::exists('admins', 'id')->where(function ($q) {
                    $q->whereIn('id', function ($sub) {
                        $sub->select('admin_id')
                            ->from('admin_role')
                            ->join('roles', 'roles.id', '=', 'admin_role.role_id')
                            ->where('roles.slug', 'Salse-Agent');
                    });
                })
            ],
            'status' => 'required|in:New,Assigned,Un-Assigned,Subscriber',
        ], [
            'phone.unique' => __('This phone number is already registered.'),
            'email.unique' => __('This email is already registered.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $lead->update([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'university' => $request->university,
                'faculty' => $request->faculty,
                'academic_year' => $request->academic_year,
                'preferred_course_id' => $request->preferred_course_id,
                'preferred_instance_id' => $request->preferred_instance_id,
                'lead_source_id' => $request->lead_source_id,
                'notes' => $request->notes,
                'status' => $request->status,
                'assigned_to' => $request->assigned_to,
            ]);

            return redirect()->route('sales.manager.leads.index')
                ->with('success', __('Lead updated successfully.'));
        } catch (\Exception $e) {
            \Log::error('Error updating lead: ' . $e->getMessage());
            return back()->with('error', __('An error occurred. Please try again.'));
        }
    }

    /**
     * حذف ليـد (Soft Delete)
     */
    public function destroy(Lead $lead)
    {
        try {
            $lead->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Error deleting lead: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * عرض الليدات المحذوفة
     */
    public function trashed()
    {
        $leads = Lead::onlyTrashed()
            ->with(['assignee', 'leadSource'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(15);

        return view('Admin.AdminControl.SalesManager.leads.trashed', compact('leads'));
    }

    /**
     * استعادة ليـد محذوف
     */
    public function restore(Lead $lead)
    {
        try {
            $lead->restore();
            return redirect()->route('sales.manager.leads.trashed')
                ->with('success', __('Lead restored successfully.'));
        } catch (\Exception $e) {
            \Log::error('Error restoring lead: ' . $e->getMessage());
            return back()->with('error', __('An error occurred.'));
        }
    }

    /**
     * حذف نهائي
     */
    public function forceDelete(Lead $lead)
    {
        try {
            $lead->scholarshipApplications()->delete(); // حذف التطبيقات المرتبطة أولًا
            $lead->forceDelete();
            return redirect()->route('sales.manager.leads.trashed')
                ->with('success', __('Lead deleted permanently.'));
        } catch (\Exception $e) {
            \Log::error('Error force-deleting lead: ' . $e->getMessage());
            return back()->with('error', __('An error occurred.'));
        }
    }

    /**
     * تغيير حالة الليد (AJAX)
     */
    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:New,Assigned,Un-Assigned,Subscriber'
        ]);

        $lead->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'label' => $lead->status_label
        ]);
    }

    /**
     * تعيين ليـد إلى موظف (AJAX)
     */
    public function assign(Request $request, Lead $lead)
    {
        $request->validate([
            'assigned_to' => 'required|exists:admins,id'
        ]);
        

        // ✅ التحقق من أن المستخدم الحالي لديه صلاحية "تعيين الليدات"
        if (!auth('admin')->user()->hasPermission('assign_leads')) {
            abort(403, 'Unauthorized action.');
        }

        // ✅ التحقق من أن الموظف المُعيَّن لديه صلاحية "رؤية الليدات الخاصة به"
        $agent = Admin::active()
            ->where('id', $request->assigned_to)
            ->whereHas('roles.permissions', function ($q) {
                $q->where('slug', 'view_my_leads');
            })
            ->firstOrFail();

        // تحديث الليد

        $lead->update([
            'assigned_to' => $agent->uuid, // ✅ صحيح
            'status' => 'Assigned'
        ]);
        // إرسال إشعار
        $agent->notify(new NewLeadAssignedNotification($lead));

        return redirect()->back()
            ->with('success', __('Lead assigned successfully.'));
    }
}