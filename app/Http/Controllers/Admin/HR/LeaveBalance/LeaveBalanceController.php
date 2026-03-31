<?php

namespace App\Http\Controllers\Admin\HR\LeaveBalance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\LeaveBalance;
use App\Models\Staff;
use App\Models\LeaveType;

class LeaveBalanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasPermission('view_leave_balance')) {
                abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
            }
            return $next($request);
        });
    }

    /**
     * عرض قائمة أرصدة الإجازات
     */
    public function index(Request $request)
    {
        $year = $request->get('year', now()->year);
        $staffId = $request->get('staff_id');
        $leaveTypeId = $request->get('leave_type_id');

        $balances = LeaveBalance::with('staff', 'leaveType')
            ->when($year, fn($q) => $q->where('for_year', $year))
            ->when($staffId, fn($q) => $q->where('staff_id', $staffId))
            ->when($leaveTypeId, fn($q) => $q->where('leave_type_id', $leaveTypeId))
            ->paginate(20);

        $staffMembers = Staff::select('id', 'first_name', 'last_name')->get();
        $leaveTypes = LeaveType::select('id', 'name_en', 'name_ar')->get();

        return view('Admin.AdminControl.HR.LeaveBalances.index', 
            compact('balances', 'staffMembers', 'leaveTypes', 'year', 'staffId', 'leaveTypeId'));
    }

    /**
     * ✅ عرض نموذج إنشاء أرصدة متعددة
     */
    public function create(Request $request)
    {
        $staffId = $request->get('staff_id');
        $year = $request->get('year', now()->year);
        $years = range(now()->year - 1, now()->year + 2);
        
        // جلب جميع أنواع الإجازات مع خصائصها
        $leaveTypes = LeaveType::select(
            'id', 'name_en', 'name_ar', 'code', 
            'default_days_per_year', 'is_paid', 'can_accrue', 'requires_attachment'
        )->orderBy('name_ar')->get();
        
        // جلب الأنواع المعينة مسبقاً لهذا الموظف في هذه السنة
        $assignedLeaveTypes = [];
        if ($staffId) {
            $assignedLeaveTypes = LeaveBalance::where('staff_id', $staffId)
                ->where('for_year', $year)
                ->pluck('leave_type_id')
                ->toArray();
        }

        return view('Admin.AdminControl.HR.LeaveBalances.create', 
            compact('leaveTypes', 'years', 'year', 'staffId', 'assignedLeaveTypes'));
    }

    /**
     * ✅ AJAX: جلب أنواع الإجازات لموظف معين (لتحديث الواجهة ديناميكياً)
     */
    public function getLeaveTypesForStaff(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|uuid|exists:staff,id',
            'year' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'بيانات غير صالحة'], 400);
        }

        $staffId = $request->staff_id;
        $year = $request->year ?? now()->year;
        
        $leaveTypes = LeaveType::select(
            'id', 'name_en', 'name_ar', 'code', 
            'default_days_per_year', 'is_paid', 'can_accrue', 'requires_attachment'
        )->orderBy('name_ar')->get();
        
        $assignedLeaveTypes = LeaveBalance::where('staff_id', $staffId)
            ->where('for_year', $year)
            ->pluck('leave_type_id')
            ->toArray();

        return response()->json([
            'success' => true,
            'leave_types' => $leaveTypes,
            'assigned' => $assignedLeaveTypes
        ]);
    }

    /**
     * ✅ حفظ أرصدة إجازات متعددة (المنطق الأساسي)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|uuid|exists:staff,id',
            'for_year' => 'required|integer|min:' . (now()->year - 5) . '|max:' . (now()->year + 5),
            'leave_type_ids' => 'required|array|min:1',
            'leave_type_ids.*' => 'uuid|exists:leave_types,id',
        ], [
            'leave_type_ids.required' => 'يرجى تحديد نوع إجازة واحد على الأقل.',
            'leave_type_ids.array' => 'بيانات أنواع الإجازات غير صحيحة.',
        ]);

        // 🔹 التحقق من عدم تكرار التعيين (staff + leave_type + year)
        $validator->after(function ($validator) use ($request) {
            $existing = LeaveBalance::where('staff_id', $request->staff_id)
                ->where('for_year', $request->for_year)
                ->whereIn('leave_type_id', $request->leave_type_ids)
                ->pluck('leave_type_id')
                ->toArray();

            if (!empty($existing)) {
                $assignedTypes = LeaveType::whereIn('id', $existing)
                    ->pluck('name_ar', 'id');
                
                $messages = [];
                foreach ($assignedTypes as $id => $name) {
                    $messages[] = "«{$name}» معين مسبقاً لهذا الموظف لسنة {$request->for_year}";
                }
                $validator->errors()->add('leave_type_ids', implode('، ', $messages));
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $createdCount = 0;
        $staff = Staff::findOrFail($request->staff_id);

        // 🔹 حلقة تكرار لإنشاء رصيد لكل نوع إجازة مختار
        foreach ($request->leave_type_ids as $leaveTypeId) {
            $leaveType = LeaveType::findOrFail($leaveTypeId);
            
            LeaveBalance::create([
                'staff_id' => $request->staff_id,
                'leave_type_id' => $leaveTypeId,
                'for_year' => $request->for_year,
                // ✅ الأيام تُؤخذ تلقائياً من تعريف نوع الإجازة
                'total_allocated' => $leaveType->default_days_per_year ?? 0,
                'used' => 0, // يبدأ من صفر
            ]);
            $createdCount++;
        }

        return redirect()->route('HR.manager.leave-balance.index')
                         ->with('success', "✅ تم إنشاء {$createdCount} رصيد إجازة للموظف {$staff->full_name} لسنة {$request->for_year} بنجاح.");
    }

    /**
     * عرض نموذج تعديل رصيد واحد (للتعديلات الفردية)
     */
    /**
 * عرض نموذج تعديل رصيد واحد
 */
public function edit(LeaveBalance $leaveBalance) // ✅ يجب أن يطابق اسم الراوت {leaveBalance}
{
    // تحميل العلاقات لضمان توفر البيانات
    $leaveBalance->load('staff', 'leaveType');
    
    $staffMembers = Staff::select('id', 'first_name', 'last_name')->get();
    $leaveTypes = LeaveType::select('id', 'name_en', 'name_ar', 'default_days_per_year')->get();
    $years = range(now()->year - 1, now()->year + 2);

    return view('Admin.AdminControl.HR.LeaveBalances.edit', [
        // ✅ تمرير المتغير باسم 'balance' ليتوافق مع الـ View
        'balance' => $leaveBalance,
        'staffMembers' => $staffMembers,
        'leaveTypes' => $leaveTypes,
        'years' => $years,
    ]);
}/**
 * تحديث رصيد واحد
 */
public function update(Request $request, LeaveBalance $leaveBalance) // ✅ مطابقة اسم الراوت
{
    $validator = Validator::make($request->all(), [
        'staff_id' => 'required|uuid|exists:staff,id',
        'leave_type_id' => 'required|uuid|exists:leave_types,id',
        'for_year' => 'required|integer|min:' . (now()->year - 5) . '|max:' . (now()->year + 5),
        'total_allocated' => 'required|numeric|min:0',
        'used' => 'required|numeric|min:0|max:' . $request->total_allocated,
    ], [
        'used.max' => 'الأيام المستخدمة لا يمكن أن تتجاوز الأيام المخصصة.',
    ]);

    $validator->after(function ($validator) use ($request, $leaveBalance) {
        $exists = LeaveBalance::where('staff_id', $request->staff_id)
            ->where('leave_type_id', $request->leave_type_id)
            ->where('for_year', $request->for_year)
            ->where('id', '!=', $leaveBalance->id)
            ->exists();
        if ($exists) {
            $validator->errors()->add('staff_id', 'يوجد رصيد مسبق لهذا الموظف ونوع الإجازة والسنة.');
        }
    });

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $leaveBalance->update([
        'staff_id' => $request->staff_id,
        'leave_type_id' => $request->leave_type_id,
        'for_year' => $request->for_year,
        'total_allocated' => $request->total_allocated,
        'used' => $request->used,
    ]);

    return redirect()->route('HR.manager.leave-balance.index')
                     ->with('success', 'تم تحديث رصيد الإجازة بنجاح.');
}// destroy
public function destroy(LeaveBalance $leaveBalance)
{
    if ($leaveBalance->used > 0) {
        return back()->withErrors(['error' => 'لا يمكن حذف رصيد به أيام مستخدمة.']);
    }
    $leaveBalance->delete();
    return redirect()->route('HR.manager.leave-balance.index')
                     ->with('success', 'تم حذف رصيد الإجازة بنجاح.');
}

// show (إذا كنت تستخدمه)
public function show(LeaveBalance $leaveBalance)
{
    $leaveBalance->load('staff', 'leaveType');
    return view('Admin.AdminControl.HR.LeaveBalances.show', compact('leaveBalance'));
}
}