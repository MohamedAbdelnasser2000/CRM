<?php

namespace App\Http\Controllers\Admin\HR\EnskipaDepartments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;
use App\Models\Admin;

class DepartmentsTeamsController extends Controller
{
    /**
     * Display a listing of the departments.
     */
    public function index()
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_departments_teams')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $departments = Department::with([
            'parent', 
            'head', 
            'children',
            'creator',
            'updater'
        ])->get();
        
        return view('Admin.AdminControl.HR.EnskipaDepartments.DepartmentsTeams', compact('departments'));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_department_team')) {
            abort(403, __('HR.YouDoNotHavePermissionToCreateDepartments'));
        }

        $parentDepartments = Department::whereNull('parent_id')->get();
        
        // عرض فقط المديرين (position = 'admin')
        $admins = Admin::active()
            ->where('position', 'admin')
            ->select('uuid', 'name', 'position')
            ->get();

        return view('Admin.AdminControl.HR.EnskipaDepartments.CreateDepartmentsTeams', 
            compact('parentDepartments', 'admins'));
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_department_team')) {
            abort(403, __('HR.YouDoNotHavePermissionToCreateDepartments'));
        }

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'objectives' => ['nullable', 'array'],
            'objectives.*' => ['string', 'max:255'],
            'parent_id' => ['nullable', 'exists:departments,id'],
            'head_id' => ['nullable', 'exists:admins,uuid'],
            'budget_allocated' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->filled('parent_id')) {
                        $parent = Department::find($request->parent_id);
                        if ($parent && $value > $parent->budget_allocated) {
                            $fail(__('HR.BudgetCannotExceedParentBudget'));
                        }
                        $totalChildrenBudget = $parent->children()->sum('budget_allocated');
                        if (($totalChildrenBudget + $value) > $parent->budget_allocated) {
                            $fail(__('HR.TotalChildrenBudgetCannotExceedParentBudget'));
                        }
                    }
                }
            ],
            'budget_spent' => ['nullable', 'numeric', 'min:0'],
            'established_at' => ['nullable', 'date', 'before_or_equal:today'],
            'review_cycle_start' => ['nullable', 'date'],
            'review_cycle_end' => ['nullable', 'date', 'after_or_equal:review_cycle_start'],
            'is_active' => ['nullable', 'boolean'],
            'is_visible_in_org_chart' => ['nullable', 'boolean'],
        ], [
            'review_cycle_end.after_or_equal' => __('HR.ReviewCycleEndMustBeAfterStart'),
            'objectives.*.max' => __('HR.ObjectiveMaxLength'),
        ]);

        // ✅ التحقق الإلزامي: فقط position = 'admin' يمكنه أن يكون head_id
        if ($request->filled('parent_id')) {
            // قسم فرعي: head_id يُورَّث من القسم الأب
            $parentDepartment = Department::with('head')->findOrFail($request->parent_id);
            
            // التأكد أن مدير القسم الأب (إن وُجد) هو admin
            if ($parentDepartment->head && $parentDepartment->head->position !== 'admin') {
                abort(403, __('HR.OnlyAdminsCanHeadDepartments'));
            }
            
            $validated['head_id'] = $parentDepartment->head_id; // قد يكون null
        } else {
            // قسم رئيسي: head_id يجب أن يشير إلى admin نشط
            if ($request->filled('head_id')) {
                $admin = Admin::active()->where('uuid', $request->head_id)->first();
                if (!$admin || $admin->position !== 'admin') {
                    abort(403, __('HR.OnlyAdminsCanHeadDepartments'));
                }
                $validated['head_id'] = $admin->uuid;
            } else {
                $validated['head_id'] = null;
            }
        }

        $validated['is_active'] = $request->filled('is_active');
        $validated['is_visible_in_org_chart'] = $request->filled('is_visible_in_org_chart');
        $validated['budget_spent'] = $validated['budget_spent'] ?? 0.00;
        $validated['created_by'] = $user->uuid;
        $validated['objectives'] = $validated['objectives'] ?? [];

        $department = Department::create($validated);

        return redirect()
            ->route('HR.manager.departments-teams.index')
            ->with('success', __('HR.DepartmentCreatedSuccessfully', ['name' => $department->name]));
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(string $departmentId)
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasPermission('edit_department_team')) {
            abort(403, __('HR.YouDoNotHavePermissionToEditDepartments'));
        }

        $department = Department::findOrFail($departmentId);

        $parentDepartments = Department::whereNull('parent_id')
            ->where('id', '!=', $department->id)
            ->get();

        // عند تعديل قسم رئيسي: عرض فقط المديرين
        $admins = collect();
        if (is_null($department->parent_id)) {
            $admins = Admin::active()
                ->where('position', 'admin')
                ->select('uuid', 'name', 'position')
                ->get();
        }

        return view('Admin.AdminControl.HR.EnskipaDepartments.EditDepartmentsTeams', 
            compact('department', 'parentDepartments', 'admins'));
    }

    /**
     * Display the specified department.
     */
    public function show(string $departmentId)
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasPermission('view_departments_teams')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $departmentModel = Department::with([
            'head',
            'parent',
            'children',
            'creator',
            'updater'
        ])->findOrFail($departmentId);

        return view('Admin.AdminControl.HR.EnskipaDepartments.ShowDepartmentsTeams', compact('departmentModel'));
    }

    /**
     * Update the specified department in storage.
     */
    public function update(Request $request, string $departmentId)
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasPermission('edit_department_team')) {
            abort(403, __('HR.YouDoNotHavePermissionToEditDepartments'));
        }

        $department = Department::findOrFail($departmentId);

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'exists:departments,id', 'different:id'],
            'head_id' => ['nullable', 'exists:admins,uuid'],
            'budget_allocated' => [
                'required', 
                'numeric', 
                'min:0',
                function ($attribute, $value, $fail) use ($request, $departmentId) {
                    $department = Department::findOrFail($departmentId);
                    
                    if ($request->filled('parent_id')) {
                        $parent = Department::find($request->parent_id);
                        if ($parent && $value > $parent->budget_allocated) {
                            $fail(__('HR.BudgetCannotExceedParentBudget'));
                        }
                        
                        $totalChildrenBudget = $parent->children()
                            ->where('id', '!=', $departmentId)
                            ->sum('budget_allocated');
                        if (($totalChildrenBudget + $value) > $parent->budget_allocated) {
                            $fail(__('HR.TotalChildrenBudgetCannotExceedParentBudget'));
                        }
                    } elseif (is_null($department->parent_id)) {
                        $totalChildrenBudget = $department->children()->sum('budget_allocated');
                        if ($totalChildrenBudget > $value) {
                            $fail(__('HR.ParentBudgetCannotBeLessThanChildrenTotal'));
                        }
                    }
                }
            ],
            'budget_spent' => ['nullable', 'numeric', 'min:0'],
            'established_at' => ['nullable', 'date', 'before_or_equal:today'],
            'review_cycle_start' => ['nullable', 'date'],
            'review_cycle_end' => ['nullable', 'date', 'after_or_equal:review_cycle_start'],
            'is_active' => ['nullable', 'boolean'],
            'is_visible_in_org_chart' => ['nullable', 'boolean'],
        ], [
            'review_cycle_end.after_or_equal' => __('HR.ReviewCycleEndMustBeAfterStart'),
            'parent_id.different' => __('HR.CannotSetDepartmentAsItsOwnParent'),
        ]);

        // ✅ التحقق الإلزامي: فقط position = 'admin' يمكنه أن يكون head_id
        if ($request->filled('parent_id')) {
            // تحويل إلى قسم فرعي → head_id يُورَّث من الأب
            $parentDepartment = Department::with('head')->findOrFail($request->parent_id);
            
            if ($parentDepartment->head && $parentDepartment->head->position !== 'admin') {
                abort(403, __('HR.OnlyAdminsCanHeadDepartments'));
            }
            
            $validated['head_id'] = $parentDepartment->head_id;
        } else {
            // بقاء/تحويل إلى قسم رئيسي
            if ($request->filled('head_id')) {
                $admin = Admin::active()->where('uuid', $request->head_id)->first();
                if (!$admin || $admin->position !== 'admin') {
                    abort(403, __('HR.OnlyAdminsCanHeadDepartments'));
                }
                $validated['head_id'] = $admin->uuid;
            } else {
                $validated['head_id'] = null;
            }
        }

        $validated['is_active'] = $request->filled('is_active');
        $validated['is_visible_in_org_chart'] = $request->filled('is_visible_in_org_chart');
        $validated['budget_spent'] = $validated['budget_spent'] ?? 0.00;
        $validated['updated_by'] = $user->uuid;

        $department->update($validated);

        return redirect()
            ->route('HR.manager.departments-teams.index')
            ->with('success', __('HR.DepartmentUpdatedSuccessfully', ['name' => $department->name]));
    }

    /**
     * Remove the specified department from storage (soft delete).
     */
    public function destroy(string $departmentId)
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasPermission('delete_department_team')) {
            abort(403, __('HR.YouDoNotHavePermissionToDeleteDepartments'));
        }

        $department = Department::findOrFail($departmentId);
        $department->delete();

        return redirect()
            ->route('HR.manager.departments-teams.index')
            ->with('success', __('HR.DepartmentDeletedSuccessfully', ['name' => $department->name]));
    }

    /**
     * Display trashed departments.
     */
    public function trashed()
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasPermission('view_departments_teams')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $departments = Department::onlyTrashed()
            ->with(['head', 'parent'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(15);

        return view('Admin.AdminControl.HR.EnskipaDepartments.trashed', compact('departments'));
    }

    /**
     * Restore a soft-deleted department.
     */
    public function restore(string $departmentId)
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasPermission('restore_department_team')) {
            abort(403, __('HR.YouDoNotHavePermissionToRestoreDepartments'));
        }

        try {
            $department = Department::withTrashed()->findOrFail($departmentId);
            $department->restore();

            return redirect()
                ->route('HR.manager.departments-teams.trashed', ['locale' => app()->getLocale()])
                ->with('success', __('HR.DepartmentRestoredSuccessfully', ['name' => $department->name]));

        } catch (\Exception $e) {
            \Log::error('Error restoring department: ' . $e->getMessage());
            return back()->with('error', __('HR.ErrorOccurredWhileRestoringDepartment'));
        }
    }
}