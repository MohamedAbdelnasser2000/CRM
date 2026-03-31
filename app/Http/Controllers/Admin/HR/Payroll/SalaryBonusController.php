<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SalaryBonus;
use App\Models\Staff;
use App\Models\Department;

class SalaryBonusController extends Controller
{
    /**
     * ✅ التحقق مما إذا كان المستخدم يمكنه إدارة مكافآت موظف معين
     */
    protected function canManageStaffBonus($admin, $staff): bool
    {
        // ✅ السوبر أدمن يمكنه الجميع
        if ($admin->is_super_admin) {
            return true;
        }
        
        // ✅ إذا كان المدير يدير قسم الموظف
        if ($staff->department_id) {
            $isDepartmentHead = $admin->departments()
                ->where('id', $staff->department_id)
                ->exists();
            
            if ($isDepartmentHead) {
                return true;
            }
        }
        
        // ✅ إذا كان المدير هو من أنشأ حساب الموظف (علاقة مباشرة)
        if ($staff->admin_id === $admin->uuid) {
            return true;
        }
        
        return false;
    }

    /**
     * ✅ التحقق مما إذا كان المستخدم يمكنه الموافقة على المكافآت
     */
    protected function canApproveBonuses($admin): bool
    {
        return $admin->hasPermission('approve_salary_bonuses');
    }

    /**
     * ✅ عرض قائمة المكافآت - مع فلترة حسب صلاحية المستخدم
     */
    public function index(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryBonuses'));
        }

        $query = SalaryBonus::with(['staff', 'approver', 'creator', 'staff.department']);

        // 🎯 فلترة النتائج حسب صلاحية المستخدم
        if (!$user->is_super_admin && !$this->canApproveBonuses($user)) {
            // مدير قسم: يرى فقط مكافآت موظفي أقسامه + المكافآت التي أنشأها
            $query->where(function ($q) use ($user) {
                // مكافآت موظفي الأقسام التي يديرها
                $q->whereHas('staff', function ($sub) use ($user) {
                    $sub->whereHas('department', function ($dept) use ($user) {
                        $dept->where('head_id', $user->uuid);
                    });
                })
                // أو المكافآت التي أنشأها المستخدم نفسه
                ->orWhere('created_by', $user->uuid);
            });
        }
        // ✅ لو المستخدم لديه صلاحية الموافقة أو سوبر أدمن: يرى كل المكافآت

        // 🔍 فلاتر البحث
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department_id')) {
            $query->whereHas('staff', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $bonuses = $query->latest()->paginate(20);
        
        // ✅ جلب الموظفين حسب صلاحية المستخدم
        $staff = $this->getAccessibleStaff($user);

        // ✅ جلب الأقسام للفلترة (للمشرفين)
        $departments = [];
        if ($this->canApproveBonuses($user) || $user->is_super_admin) {
            $departments = Department::active()->orderBy('name_en')->get();
        }

        return view('Admin.AdminControl.HR.Payroll.Bonuses.index', 
            compact('bonuses', 'staff', 'departments'));
    }

    /**
     * ✅ جلب الموظفين المتاحين للمستخدم الحالي
     */
    protected function getAccessibleStaff($admin)
    {
        if ($admin->is_super_admin || $this->canApproveBonuses($admin)) {
            // ✅ يرى كل الموظفين النشطين
            return Staff::active()->orderBy('first_name')->get();
        }

        // ✅ مدير القسم: يرى موظفي أقسامه فقط + الموظفين المرتبطين به مباشرة
        $staffQuery = Staff::active();
        
        $staffQuery->where(function ($q) use ($admin) {
            // موظفو الأقسام التي يديرها
            $q->whereHas('department', function ($dept) use ($admin) {
                $dept->where('head_id', $admin->uuid);
            })
            // أو الموظفين المرتبطين به مباشرة
            ->orWhere('admin_id', $admin->uuid);
        });
        
        return $staffQuery->orderBy('first_name')->get();
    }

    /**
     * ✅ عرض نموذج إنشاء مكافأة
     */
    public function create()
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToCreateBonuses'));
        }

        $staff = $this->getAccessibleStaff($user);

        return view('Admin.AdminControl.HR.Payroll.Bonuses.create', compact('staff'));
    }

    /**
     * ✅ حفظ مكافأة جديدة
     */
    public function store(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToCreateBonuses'));
        }

        $validated = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:performance,holiday,achievement,commission,other'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'is_taxable' => ['nullable', 'boolean'],
            'bonus_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        // ✅ التحقق من أن الموظف تابع لمدير القسم أو مرتبط بالمستخدم
        $staff = Staff::with('department')->findOrFail($validated['staff_id']);
        
        if (!$this->canManageStaffBonus($user, $staff)) {
            abort(403, __('HR.YouCannotCreateBonusForThisStaff'));
        }

        $bonus = SalaryBonus::create([
            ...$validated,
            'is_taxable' => $request->filled('is_taxable'),
            'status' => 'pending',
            'created_by' => $user->uuid,
        ]);

        // 📩 إرسال إشعار للمسؤولين الذين لديهم صلاحية الموافقة (اختياري)
        // $this->notifyApprovers($bonus);

        return redirect()
            ->route('HR.manager.payroll.bonuses.index')
            ->with('success', __('HR.BonusSubmittedSuccessfully'));
    }

    /**
     * ✅ عرض تفاصيل المكافأة
     */
    public function show(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryBonuses'));
        }
        
        $bonus = SalaryBonus::with([
            'staff', 'staff.department', 'approver', 'creator'
        ])->findOrFail($id);

        // ✅ التحقق من صلاحية العرض
        if (!$user->is_super_admin && !$this->canApproveBonuses($user)) {
            if (!$this->canManageStaffBonus($user, $bonus->staff) && $bonus->created_by !== $user->uuid) {
                abort(403, __('HR.YouDoNotHavePermissionToViewThisBonus'));
            }
        }

        return view('Admin.AdminControl.HR.Payroll.Bonuses.show', compact('bonus'));
    }

    /**
     * ✅ عرض نموذج تعديل المكافأة
     */
    public function edit(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToEditBonuses'));
        }

        $bonus = SalaryBonus::with('staff')->findOrFail($id);
        
        // ✅ لا يمكن تعديل مكافأة تمت معالجتها
        if ($bonus->status !== 'pending') {
            abort(403, __('HR.CannotEditProcessedBonus'));
        }
        
        // ✅ التحقق من صلاحية التعديل
        if (!$user->is_super_admin) {
            if ($bonus->created_by !== $user->uuid && !$this->canManageStaffBonus($user, $bonus->staff)) {
                abort(403, __('HR.YouCannotEditThisBonus'));
            }
        }
        
        $staff = $this->getAccessibleStaff($user);
        
        return view('Admin.AdminControl.HR.Payroll.Bonuses.edit', compact('bonus', 'staff'));
    }

    /**
     * ✅ تحديث المكافأة
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToEditBonuses'));
        }

        $bonus = SalaryBonus::findOrFail($id);

        if ($bonus->status !== 'pending') {
            abort(403, __('HR.CannotEditProcessedBonus'));
        }

        // ✅ التحقق من صلاحية التعديل
        if (!$user->is_super_admin) {
            if ($bonus->created_by !== $user->uuid && !$this->canManageStaffBonus($user, $bonus->staff)) {
                abort(403, __('HR.YouCannotEditThisBonus'));
            }
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:performance,holiday,achievement,commission,other'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'is_taxable' => ['nullable', 'boolean'],
            'bonus_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $bonus->update([
            ...$validated,
            'is_taxable' => $request->filled('is_taxable'),
        ]);

        return redirect()
            ->route('HR.manager.payroll.bonuses.index')
            ->with('success', __('HR.BonusUpdatedSuccessfully'));
    }

    /**
     * ✅ ✅ ✅ الموافقة على المكافأة - للمسؤولين فقط ✅ ✅ ✅
     */
    public function approve(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        // ✅ التحقق من صلاحية الموافقة فقط
        if (!$user || !$this->canApproveBonuses($user)) {
            abort(403, __('HR.YouDoNotHavePermissionToApproveBonuses'));
        }

        $bonus = SalaryBonus::with('staff')->findOrFail($id);

        // ✅ لا يمكن الموافقة على مكافأة غير معلقة
        if ($bonus->status !== 'pending') {
            return back()->with('error', __('HR.BonusAlreadyProcessed'));
        }

        // ✅ تنفيذ الموافقة ضمن معاملة لضمان السلامة
        DB::transaction(function () use ($bonus, $user) {
            $bonus->update([
                'status' => 'approved',
                'approved_by' => $user->uuid,
                'approved_at' => now(),
            ]);

            // 🎯 هنا يمكنك إضافة منطق إضافي عند الموافقة:
            // - تحديث كشف الراتب
            // - إرسال إشعار للموظف
            // - تسجيل في Log النظام
        });

        // 📩 إشعار الموظف بالمكافأة المعتمدة (اختياري)
        // $bonus->staff->notify(new BonusApprovedNotification($bonus));

        return back()->with('success', __('HR.BonusApprovedSuccessfully'));
    }

    /**
     * ✅ حذف المكافأة
     */
    public function destroy(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('delete_salary_bonuses')) {
            abort(403, __('HR.YouDoNotHavePermissionToDeleteBonuses'));
        }

        $bonus = SalaryBonus::findOrFail($id);

        if ($bonus->status !== 'pending') {
            abort(403, __('HR.CannotDeleteProcessedBonus'));
        }

        // ✅ التحقق من صلاحية الحذف
        if (!$user->is_super_admin && $bonus->created_by !== $user->uuid) {
            abort(403, __('HR.YouCannotDeleteThisBonus'));
        }

        $bonus->delete();

        return redirect()
            ->route('HR.manager.payroll.bonuses.index')
            ->with('success', __('HR.BonusDeletedSuccessfully'));
    }
}