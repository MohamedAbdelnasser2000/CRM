<?php

namespace App\Http\Controllers\Admin\HR\LeaveType;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;


use App\Exports\StaffTemplateExport;
use App\Exports\StaffExport;
use App\Imports\StaffImport;
use App\Models\Staff;
use App\Models\Department;
use App\Models\Role;
use App\Models\Admin;
use App\Models\LeaveType;

class LeaveTypeController extends Controller
{
    
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasPermission('view_leave_type')) {
                abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
            }
            return $next($request);
        });
    }

    /**
     * عرض قائمة أنواع الإجازات
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $leaveTypes = LeaveType::when($search, function ($query) use ($search) {
                return $query->where('name_en', 'like', "%{$search}%")
                             ->orWhere('name_ar', 'like', "%{$search}%")
                             ->orWhere('code', 'like', "%{$search}%");
            })
            ->paginate(15);

        return view('Admin.AdminControl.HR.LeaveTypes.index', compact('leaveTypes', 'search'));
    }

    /**
     * عرض نموذج إنشاء نوع إجازة جديد
     */
    public function create()
    {
        return view('Admin.AdminControl.HR.LeaveTypes.create');
    }

    /**
     * حفظ نوع إجازة جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'code' => 'required|string|regex:/^[A-Z0-9_]+$/|unique:leave_types,code',
            'default_days_per_year' => 'nullable|integer|min:0',
            'is_paid' => 'nullable|boolean',
            'can_accrue' => 'nullable|boolean',
            'requires_attachment' => 'nullable|boolean',
        ], [
            'code.regex' => 'يجب أن يحتوي الرمز على أحرف كبيرة وأرقام وشرطات سفلية فقط (مثل: ANNUAL).',
            'code.unique' => 'هذا الرمز مستخدم مسبقًا.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        LeaveType::create([
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'code' => strtoupper($request->code), // توحيد الحروف الكبيرة
            'default_days_per_year' => $request->default_days_per_year ?? 0,
            'is_paid' => $request->boolean('is_paid'), // ← إذا لم يُرسل، يُرجع false
            'can_accrue' => $request->boolean('can_accrue'),
            'requires_attachment' => $request->boolean('requires_attachment'),
        ]);

        return redirect()->route('HR.manager.leave-type.index')
                         ->with('success', 'تم إنشاء نوع الإجازة بنجاح.');
    }

    /**
     * عرض نموذج تعديل نوع إجازة
     */
    public function edit(LeaveType $leaveType)
    {
        return view('Admin.AdminControl.HR.LeaveTypes.edit', compact('leaveType'));
    }

    /**
     * تحديث نوع إجازة
     */
    public function update(Request $request, LeaveType $leaveType)
    {
        $validator = Validator::make($request->all(), [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'code' => 'required|string|regex:/^[A-Z0-9_]+$/|unique:leave_types,code,' . $leaveType->id . ',id',
            'default_days_per_year' => 'nullable|integer|min:0',
            'is_paid' => 'required|boolean',
            'can_accrue' => 'required|boolean',
            'requires_attachment' => 'required|boolean',
        ], [
            'code.regex' => 'يجب أن يحتوي الرمز على أحرف كبيرة وأرقام وشرطات سفلية فقط (مثل: ANNUAL).',
            'code.unique' => 'هذا الرمز مستخدم مسبقًا.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $leaveType->update([
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'code' => strtoupper($request->code),
            'default_days_per_year' => $request->default_days_per_year ?? 0,
            'is_paid' => $request->boolean('is_paid'),
            'can_accrue' => $request->boolean('can_accrue'),
            'requires_attachment' => $request->boolean('requires_attachment'),
        ]);

        return redirect()->route('HR.manager.leave-type.index')
                         ->with('success', 'تم تحديث نوع الإجازة بنجاح.');
    }

    /**
     * حذف نوع إجازة
     */
    public function destroy(LeaveType $leaveType)
    {
        // منع حذف النوع إذا كان مستخدمًا في طلبات أو أرصدة
        if ($leaveType->leaveRequests()->exists() || $leaveType->leaveBalances()->exists()) {
            return back()->withErrors(['error' => 'لا يمكن حذف هذا النوع لأنه مستخدم في طلبات أو أرصدة إجازات.']);
        }

        $leaveType->delete();

        return redirect()->route('HR.manager.leave-type.index')
                         ->with('success', 'تم حذف نوع الإجازة بنجاح.');
    }
}