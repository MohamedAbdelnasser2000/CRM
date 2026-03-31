<?php

namespace App\Http\Controllers\Admin\HR\LeaveRequest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\LeaveRequest;
use App\Models\Staff;
use App\Models\LeaveType;
use App\Models\SalaryDeduction;
use App\Models\Admin;
use App\Models\Department;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{ 
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * ✅ Helper: التحقق من الصلاحية
     */
    private function checkPermission(string $permissionSlug): \App\Models\Admin
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->hasPermission($permissionSlug)) {
            abort(403, __('HR.Unauthorized'));
        }
        return $admin;
    }

    /**
     * عرض قائمة طلبات الإجازة
     */
    /**
 * عرض قائمة طلبات الإجازة - مع تصفية ذكية حسب دور المستخدم
 */
public function index(Request $request)
{
    $admin = Auth::guard('admin')->user()->load(['roles.permissions']);
    
    // ✅ بدء الاستعلام مع العلاقات المطلوبة
    $query = LeaveRequest::with(['staff', 'leaveType', 'approvedBy', 'departmentReviewer', 'staff.department']);
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 التصفية الذكية حسب دور المستخدم
    // ═══════════════════════════════════════════════════════════
    
    // 🔹 حالة 1: موظف عادي - يرى طلباته فقط
    if (!$admin->hasPermission('review_leave_request') && !$admin->hasPermission('approve_leave_request')) {
        // البحث عن سجل الموظف المرتبط بهذا المدير
        $staff = Staff::where('admin_id', $admin->uuid)->first();
        
        if ($staff) {
            $query->where('staff_id', $staff->id);
        } else {
            // إذا لم يكن له سجل موظف، لا يظهر أي طلبات
            $query->whereRaw('1 = 0');
        }
    }
    // 🔹 حالة 2: مدير قسم - يرى طلبات قسمه والأقسام الفرعية
    elseif ($admin->hasPermission('review_leave_request')) {
        // جلب جميع معرفات الأقسام التي يديرها هذا المدير (رئيسية + فرعية)
        $departmentIds = $this->getDepartmentIdsManagedByAdmin($admin);
        
        if (!empty($departmentIds)) {
            $query->whereHas('staff', function($q) use ($departmentIds) {
                $q->whereIn('department_id', $departmentIds);
            });
        } else {
            // إذا لم يدر أي قسم، لا يظهر أي طلبات
            $query->whereRaw('1 = 0');
        }
    }
    // 🔹 حالة 3: موارد بشرية (HR) - يرى فقط الطلبات في مرحلة المراجعة النهائية
    elseif ($admin->hasPermission('approve_leave_request')) {
        $query->where('workflow_status', 'pending_hr');
    }
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 تطبيق فلاتر البحث الإضافية (إن وجدت)
    // ═══════════════════════════════════════════════════════════
    
    $status = $request->get('status', 'all');
    $workflowStatus = $request->get('workflow_status', 'all');
    $staffId = $request->get('staff_id');
    $leaveTypeId = $request->get('leave_type_id');
    
    // فلتر الحالة العامة
    if ($status !== 'all') {
        $query->where('status', $status);
    }
    
    // فلتر مرحلة سير العمل
    if ($workflowStatus !== 'all') {
        $query->where('workflow_status', $workflowStatus);
    }
    
    // فلتر الموظف (يظهر فقط لمن يملك صلاحية المشاهدة الواسعة)
    if ($staffId && ($admin->hasPermission('review_leave_request') || $admin->hasPermission('approve_leave_request'))) {
        $query->where('staff_id', $staffId);
    }
    
    // فلتر نوع الإجازة
    if ($leaveTypeId) {
        $query->where('leave_type_id', $leaveTypeId);
    }
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 تنفيذ الاستعلام والترقيم
    // ═══════════════════════════════════════════════════════════
    
    $requests = $query->latest()->paginate(20);
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 تحضير البيانات للعرض
    // ═══════════════════════════════════════════════════════════
    
    $staffMembers = collect();
    $leaveTypes = LeaveType::select('id', 'name_en', 'name_ar')->get();
    
    // تحميل قائمة الموظفين للفلتر (فقط لمديري الأقسام والـ HR)
    if ($admin->hasPermission('review_leave_request') || $admin->hasPermission('approve_leave_request')) {
        if ($admin->hasPermission('review_leave_request')) {
            // مدير القسم: يرى موظفي قسمه فقط
            $departmentIds = $this->getDepartmentIdsManagedByAdmin($admin);
            $staffMembers = Staff::whereIn('department_id', $departmentIds)
                ->select('id', 'first_name', 'last_name')
                ->orderBy('first_name')
                ->get();
        } else {
            // HR: يرى جميع الموظفين
            $staffMembers = Staff::select('id', 'first_name', 'last_name')
                ->orderBy('first_name')
                ->get();
        }
    }
    
    return view('Admin.AdminControl.HR.LeaveRequests.index', 
        compact('requests', 'staffMembers', 'leaveTypes', 'status', 'workflowStatus', 'staffId', 'leaveTypeId'));
}

/**
 * ✅ Helper: جلب جميع معرفات الأقسام التي يديرها مدير معين (بما فيها الفروع)
 * 
 * @param Admin $admin
 * @return array
 */
private function getDepartmentIdsManagedByAdmin(Admin $admin): array
{
    $departmentIds = [];
    
    // 🔹 1. جلب الأقسام التي يديرها هذا المدير مباشرة (head_id = admin->uuid)
    $directDepartments = Department::where('head_id', $admin->uuid)
        ->select('id')
        ->get();
    
    foreach ($directDepartments as $dept) {
        $departmentIds[] = $dept->id;
        
        // 🔹 2. جلب الأقسام الفرعية بشكل متكرر (Recursive)
        $this->getChildDepartmentIds($dept->id, $departmentIds);
    }
    
    return array_unique($departmentIds);
}

/**
 * 🔹 Helper داخلي: جلب معرفات الأقسام الفرعية بشكل متكرر
 * 
 * @param string $parentId
 * @param array &$ids
 * @return void
 */
private function getChildDepartmentIds(string $parentId, array &$ids): void
{
    $children = Department::where('parent_id', $parentId)
        ->select('id')
        ->get();
    
    foreach ($children as $child) {
        $ids[] = $child->id;
        // استدعاء متكرر للأقسام الأعمق
        $this->getChildDepartmentIds($child->id, $ids);
    }
}


    /**
     * عرض نموذج إنشاء طلب جديد
     */
    /**
 * عرض نموذج إنشاء طلب جديد - مع تصفية الموظفين حسب دور المستخدم
 */
public function create(Request $request)
{
    $this->checkPermission('submit_leave_request');
    
    $admin = Auth::guard('admin')->user()->load(['roles.permissions']);
    $staffId = $request->get('staff_id');
    $year = $request->get('year', now()->year);
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 تحديد قائمة الموظفين المعروضة حسب دور المستخدم
    // ═══════════════════════════════════════════════════════════
    
    $staffMembers = collect();
    
    // 🔹 حالة 1: موظف عادي - لا يظهر له قائمة، سيُستخدم سجله تلقائياً
    if (!$admin->hasPermission('review_leave_request') && !$admin->hasPermission('approve_leave_request')) {
        $myStaff = Staff::where('admin_id', $admin->uuid)->first();
        if ($myStaff) {
            $staffId = $myStaff->id; // تعيين الموظف تلقائياً
        }
    }
    // 🔹 حالة 2: مدير قسم - يرى موظفي قسمه فقط
    elseif ($admin->hasPermission('review_leave_request')) {
        $departmentIds = $this->getDepartmentIdsManagedByAdmin($admin);
        $staffMembers = Staff::whereIn('department_id', $departmentIds)
            ->select('id', 'first_name', 'last_name', 'department_id')
            ->with('department:name_ar')
            ->orderBy('first_name')
            ->get();
    }
    // 🔹 حالة 3: موارد بشرية (HR) - يرى جميع الموظفين
    elseif ($admin->hasPermission('approve_leave_request')) {
        $staffMembers = Staff::select('id', 'first_name', 'last_name')
            ->orderBy('first_name')
            ->get();
    }
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 جلب أنواع الإجازات إذا تم اختيار موظف
    // ═══════════════════════════════════════════════════════════
    
    $leaveTypes = collect();
    if ($staffId) {
        $leaveTypes = $this->getAssignedLeaveTypes($staffId, $year);
    }
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 تمرير المتغيرات للعرض
    // ═══════════════════════════════════════════════════════════
    
    return view('Admin.AdminControl.HR.LeaveRequests.create', 
        compact('staffMembers', 'leaveTypes', 'staffId', 'year', 'admin'));
}

    /**
     * ✅ AJAX: جلب أنواع الإجازات المعينة لموظف معين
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
        $leaveTypes = $this->getAssignedLeaveTypes($staffId, $year);

        return response()->json([
            'success' => true,
            'leave_types' => $leaveTypes,
            'year' => $year
        ]);
    }

    /**
     * 🔹 Helper: حساب الراتب اليومي للموظف
     */
    private function calculateDailySalary(Staff $staff): float
    {
        try {
            $salaryStructure = $staff->salaryStructure;
            
            if ($salaryStructure && $salaryStructure->is_active) {
                $grossSalary = bcadd(
                    bcadd($salaryStructure->basic_salary ?? 0, $salaryStructure->housing_allowance ?? 0, 2),
                    bcadd($salaryStructure->transport_allowance ?? 0, $salaryStructure->other_allowances ?? 0, 2),
                    2
                );
                $fixedDeductions = $salaryStructure->fixed_deductions ?? 0;
                $netSalary = bcsub($grossSalary, $fixedDeductions, 2);
                
                $dailySalary = $salaryStructure->payment_frequency === 'monthly' 
                    ? bcdiv($netSalary, 30, 2) 
                    : $this->calculateDailyFromOtherFrequency($salaryStructure, $netSalary);
                
                return max(0, round($dailySalary, 2));
            }

            // Fallback للحقول القديمة
            if ($staff->salary_amount > 0) {
                return match($staff->salary_type) {
                    'daily' => round($staff->salary_amount, 2),
                    'hourly' => round($staff->salary_amount * 8, 2),
                    'weekly' => round($staff->salary_amount / 5, 2),
                    'monthly' => round($staff->salary_amount / 30, 2),
                    default => round($staff->salary_amount / 30, 2),
                };
            }
            return 0.00;
        } catch (\Exception $e) {
            \Log::error('Salary calculation error: ' . $e->getMessage());
            return 0.00;
        }
    }

    private function calculateDailyFromOtherFrequency($structure, float $netAmount): float
    {
        return match($structure->payment_frequency) {
            'daily' => $netAmount,
            'weekly' => round($netAmount / 5, 2),
            'hourly' => round($netAmount * 8, 2),
            'monthly' => round($netAmount / 30, 2),
            default => round($netAmount / 30, 2),
        };
    }

    /**
     * 🔹 Helper: جلب أنواع الإجازات المعينة للموظف
     */
    private function getAssignedLeaveTypes(string $staffId, int $year)
    {
        $staff = Staff::findOrFail($staffId);
        $dailySalary = $this->calculateDailySalary($staff);

        return \DB::table('leave_balances')
            ->join('leave_types', 'leave_balances.leave_type_id', '=', 'leave_types.id')
            ->where('leave_balances.staff_id', $staffId)
            ->where('leave_balances.for_year', $year)
            ->whereRaw('(leave_balances.total_allocated - leave_balances.used) > 0')
            ->select(
                'leave_types.id', 'leave_types.name_en', 'leave_types.name_ar',
                'leave_types.code', 'leave_types.requires_attachment', 'leave_types.is_paid',
                'leave_balances.total_allocated', 'leave_balances.used',
                \DB::raw('(leave_balances.total_allocated - leave_balances.used) as remaining'),
                \DB::raw($dailySalary . ' as deduction_per_day')
            )
            ->orderBy('leave_types.name_ar')
            ->get();
    }

    /**
     * حفظ طلب جديد
     */
    /**
 * حفظ طلب جديد - مع التحقق من أن المستخدم يمكنه التقديم لهذا الموظف
 */
public function store(Request $request)
{
    $this->checkPermission('submit_leave_request');
    
    $admin = Auth::guard('admin')->user();
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 التحقق من أن المستخدم يمكنه التقديم لهذا الموظف المحدد
    // ═══════════════════════════════════════════════════════════
    
    $requestedStaffId = $request->staff_id;
    $canSubmitForThisStaff = false;
    
    // حالة 1: موظف عادي - يمكنه التقديم لنفسه فقط
    if (!$admin->hasPermission('review_leave_request') && !$admin->hasPermission('approve_leave_request')) {
        $myStaff = Staff::where('admin_id', $admin->uuid)->first();
        $canSubmitForThisStaff = $myStaff && $myStaff->id === $requestedStaffId;
    }
    // حالة 2: مدير قسم - يمكنه التقديم لموظفي قسمه فقط
    elseif ($admin->hasPermission('review_leave_request')) {
        $departmentIds = $this->getDepartmentIdsManagedByAdmin($admin);
        $canSubmitForThisStaff = Staff::where('id', $requestedStaffId)
            ->whereIn('department_id', $departmentIds)
            ->exists();
    }
    // حالة 3: موارد بشرية - يمكنه التقديم لأي موظف
    elseif ($admin->hasPermission('approve_leave_request')) {
        $canSubmitForThisStaff = Staff::where('id', $requestedStaffId)->exists();
    }
    
    if (!$canSubmitForThisStaff) {
        abort(403, __('HR.UnauthorizedToRequestForThisStaff'));
    }
    
    // ═══════════════════════════════════════════════════════════
    // 🔹 باقي كود التحقق والحفظ (كما هو)
    // ═══════════════════════════════════════════════════════════
    
    $validator = Validator::make($request->all(), [
        'staff_id' => 'required|uuid|exists:staff,id',
        'leave_type_id' => 'required|uuid|exists:leave_types,id',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'nullable|string|max:1000',
        'attachments' => 'nullable|array|max:5',
        'attachments.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
    ]);
     

        $validator->after(function ($validator) use ($request) {
            $leaveType = LeaveType::find($request->leave_type_id);
            if ($leaveType && $leaveType->requires_attachment) {
                if (!$request->hasFile('attachments') || count($request->file('attachments')) === 0) {
                    $validator->errors()->add('attachments', 'هذا النوع من الإجازة يتطلب إرفاق مستند.');
                }
            }
            $balance = \DB::table('leave_balances')
                ->where('staff_id', $request->staff_id)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('for_year', now()->year)
                ->first();
            if (!$balance) {
                $validator->errors()->add('leave_type_id', 'هذا النوع غير معين لهذا الموظف لسنة '.now()->year);
                return;
            }
            $remaining = $balance->total_allocated - $balance->used;
            $totalDays = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date)) + 1;
            if ($remaining < $totalDays) {
                $validator->errors()->add('end_date', "الرصيد المتاح ($remaining يوم) لا يكفي لهذه الفترة ($totalDays أيام).");
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('leave-requests/' . date('Y/m'), 'public');
                $attachmentPaths[] = $path;
            }
        }

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        LeaveRequest::create([
            'staff_id' => $request->staff_id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'reason' => $request->reason,
            'attachments' => json_encode($attachmentPaths),
            'status' => 'pending',
            'workflow_status' => 'pending_department',
        ]);

        return redirect()->route('HR.manager.leave-request.index')
                         ->with('success', '✅ تم تقديم طلب الإجازة، وسيتم مراجعته من قبل مدير القسم.');
    }

    /**
 * ✅ مراجعة الطلب من قبل مدير القسم (مُصحح)
 */
public function reviewByDepartment(Request $request, LeaveRequest $leaveRequest)
{
    try {
        $admin = Auth::guard('admin')->user();
        
        // 🔹 التحقق من الصلاحية
        if (!$admin || !$admin->hasPermission('review_leave_request')) {
            abort(403, __('HR.Unauthorized'));
        }
        
        // 🔹 التحقق من أن المدير يدير قسم الموظف
        if (!$leaveRequest->staff->department_id || 
            $leaveRequest->staff->department->head_id !== $admin->uuid) {
            abort(403, __('HR.NotYourDepartmentStaff'));
        }
        
        // 🔹 التحقق من مرحلة سير العمل
        if (!$leaveRequest->isPendingDepartment()) {
            return back()->withErrors(['error' => __('HR.RequestNotInDepartmentReview')]);
        }

        // 🔹 التحقق من صحة البيانات
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:forward_to_hr,reject',
            'department_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // 🔹 معالجة الإجراء المطلوب
        $action = $request->input('action');
        
        if ($action === 'forward_to_hr') {
            // ✅ تمرير الطلب للموارد البشرية
            $leaveRequest->update([
                'workflow_status' => 'pending_hr',
                'department_reviewed_by' => $admin->uuid,
                'department_reviewed_at' => now(),
                'department_notes' => $request->input('department_notes'),
            ]);
            
            \Log::info('Leave request forwarded to HR', [
                'leave_request_id' => $leaveRequest->id,
                'reviewed_by' => $admin->uuid,
            ]);
            
            return back()->with('success', __('HR.RequestForwardedToHR'));
            
        } elseif ($action === 'reject') {
            // ✅ رفض الطلب من مستوى القسم
            $leaveRequest->update([
                'workflow_status' => 'rejected',
                'status' => 'rejected',
                'department_reviewed_by' => $admin->uuid,
                'department_reviewed_at' => now(),
                'department_notes' => $request->input('department_notes'),
            ]);
            
            \Log::info('Leave request rejected by department', [
                'leave_request_id' => $leaveRequest->id,
                'reviewed_by' => $admin->uuid,
            ]);
            
            return back()->with('success', __('HR.RequestRejectedByDepartment'));
        }
        
        // ✅ حالة غير متوقعة
        return back()->withErrors(['error' => __('HR.InvalidAction')]);
        
    } catch (\Exception $e) {
        // ✅ تسجيل الخطأ للتشخيص
        \Log::error('Error in reviewByDepartment: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'leave_request_id' => $leaveRequest->id ?? null,
            'admin_id' => Auth::guard('admin')->id() ?? null,
            'request_data' => $request->all(),
        ]);
        
        // ✅ إعادة المستخدم مع رسالة خطأ ودية
        return back()->withErrors(['error' => __('HR.UnexpectedError')])->withInput();
    }
}

    /**
     * ✅ الموافقة النهائية من الموارد البشرية
     */
    public function approve(LeaveRequest $leaveRequest)
    {
        $admin = $this->checkPermission('approve_leave_request');
        
        if (!$leaveRequest->isPendingHR()) {
            return response()->json(['error' => 'هذا الطلب لم يصل لمرحلة الموارد البشرية بعد.'], 422);
        }

        $startDate = Carbon::parse($leaveRequest->start_date);
        $endDate = Carbon::parse($leaveRequest->end_date);
        
        $overlapping = LeaveRequest::where('staff_id', $leaveRequest->staff_id)
            ->where('id', '!=', $leaveRequest->id)
            ->where('status', 'approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function ($q2) use ($startDate, $endDate) {
                      $q2->where('start_date', '<=', $startDate)->where('end_date', '>=', $endDate);
                  });
            })->exists();

        if ($overlapping) {
            return response()->json(['error' => 'لا يمكن الموافقة: يوجد إجازة معتمدة تتداخل مع هذه الفترة.'], 422);
        }

        $balance = $leaveRequest->staff->getOrCreateLeaveBalance($leaveRequest->leave_type_id);
        if ($balance->remaining < $leaveRequest->total_days) {
            return response()->json(['error' => 'رصيد الإجازة غير كافٍ.'], 422);
        }

        $leaveType = $leaveRequest->leaveType;
        $deductionAmount = 0;
        $deductionCreated = false;

        if ((int)$leaveType->is_paid === 0 && $leaveRequest->total_days > 0) {
            $dailySalary = $this->calculateDailySalary($leaveRequest->staff);
            if ($dailySalary > 0) {
                $deductionAmount = round($dailySalary * $leaveRequest->total_days, 2);
                $startDateFormatted = $startDate->format('Y-m-d');
                $endDateFormatted = $endDate->format('Y-m-d');

                $deductionTitle = sprintf('%s: %s - %d %s - من %s إلى %s',
                    __('HR.DeductionForLeave'), $leaveType->name_ar,
                    $leaveRequest->total_days, __('HR.Days'),
                    $startDateFormatted, $endDateFormatted);

                $deduction = SalaryDeduction::create([
                    'staff_id' => $leaveRequest->staff_id,
                    'title' => $deductionTitle,
                    'type' => 'other',
                    'total_amount' => $deductionAmount,
                    'deducted_amount' => 0,
                    'remaining_amount' => $deductionAmount,
                    'is_installment' => false,
                    'start_date' => $leaveRequest->start_date,
                    'end_date' => $leaveRequest->end_date,
                    'reason' => __('HR.DeductionReason', [
                        'leave_type' => $leaveType->name_ar,
                        'days' => $leaveRequest->total_days,
                        'daily_rate' => number_format($dailySalary, 2)
                    ]),
                    'status' => 'active',
                    'approved_by' => $admin->uuid,
                    'approved_at' => now(),
                    'created_by' => $admin->uuid,
                ]);
                if ($deduction?->exists) $deductionCreated = true;
            }
        }

        $leaveRequest->update([
            'status' => 'approved',
            'workflow_status' => 'approved',
            'approved_by' => $admin->uuid,
            'approved_at' => now(),
        ]);
        $balance->update(['used' => $balance->used + $leaveRequest->total_days]);

        $message = __('HR.LeaveRequestApproved');
        if ($deductionCreated && $deductionAmount > 0) {
            $message .= ' - ' . __('HR.DeductionCreated', ['amount' => number_format($deductionAmount, 2)]);
        }
        return response()->json(['success' => $message]);
    }

    /**
     * عرض نموذج تعديل الطلب
     */
    public function edit(LeaveRequest $leaveRequest)
    {
        $this->checkPermission('edit_leave_request');
        $staffMembers = Staff::select('id', 'first_name', 'last_name')->get();
        $leaveTypes = LeaveType::select('id', 'name_en', 'name_ar')->get();
        return view('Admin.AdminControl.HR.LeaveRequests.edit', 
            compact('leaveRequest', 'staffMembers', 'leaveTypes'));
    }

    /**
     * تحديث الطلب
     */
    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        $this->checkPermission('edit_leave_request');
        
        if (in_array($leaveRequest->status, ['approved', 'rejected'])) {
            return back()->withErrors(['error' => 'لا يمكن تعديل طلب إجازة تم اعتماده أو رفضه مسبقًا.']);
        }

        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|uuid|exists:staff,id',
            'leave_type_id' => 'required|uuid|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:pending,approved,rejected,cancelled',
            'reason' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) return back()->withErrors($validator)->withInput();

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        $overlapping = LeaveRequest::where('staff_id', $request->staff_id)
            ->where('id', '!=', $leaveRequest->id)
            ->where('status', '!=', 'rejected')
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function ($q2) use ($startDate, $endDate) {
                      $q2->where('start_date', '<=', $startDate)->where('end_date', '>=', $endDate);
                  });
            })->exists();

        if ($overlapping) return back()->withErrors(['error' => 'يوجد طلب إجازة آخر يتداخل مع هذه الفترة.']);

        $leaveRequest->update([
            'staff_id' => $request->staff_id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'status' => $request->status,
            'reason' => $request->reason,
            'approved_by' => $request->status === 'approved' ? Auth::guard('admin')->user()->uuid : null,
            'approved_at' => $request->status === 'approved' ? now() : null,
        ]);

        if ($request->status === 'approved') {
            $balance = $leaveRequest->staff->getOrCreateLeaveBalance($request->leave_type_id);
            $balance->update(['used' => $balance->used + $totalDays]);
        }

        return redirect()->route('HR.manager.leave-request.index')
                         ->with('success', 'تم تحديث طلب الإجازة بنجاح.');
    }

    /**
     * ✅ AJAX: جلب تفاصيل طلب إجازة
     */
    public function getDetails(Request $request)
    {
        $validator = Validator::make($request->all(), ['id' => 'required|uuid|exists:leave_requests,id']);
        if ($validator->fails()) return response()->json(['error' => 'بيانات غير صالحة'], 400);

        $leaveRequest = LeaveRequest::with(['staff', 'leaveType'])->findOrFail($request->id);
        $dailySalary = $this->calculateDailySalary($leaveRequest->staff);

        return response()->json([
            'success' => true,
            'request' => [
                'id' => $leaveRequest->id,
                'staff_id' => $leaveRequest->staff->id,
                'staff_name' => $leaveRequest->staff->full_name,
                'leave_type' => $leaveRequest->leaveType->name_ar,
                'leave_type_en' => $leaveRequest->leaveType->name_en,
                'is_paid' => (int)$leaveRequest->leaveType->is_paid,
                'start_date' => $leaveRequest->start_date->format('Y-m-d'),
                'end_date' => $leaveRequest->end_date->format('Y-m-d'),
                'total_days' => $leaveRequest->total_days,
                'daily_salary' => $dailySalary,
                'reason' => $leaveRequest->reason,
            ]
        ]);
    }

    /**
     * ✅ الموافقة مع خصم مالي (من المودال)
     */
    public function approveWithDeduction(Request $request, LeaveRequest $leave_request)
    {
        $admin = $this->checkPermission('approve_leave_request');
        
        if (!$leave_request->isPendingHR()) {
            return response()->json(['error' => 'هذا الطلب لم يصل لمرحلة الموارد البشرية بعد.'], 422);
        }

        $balance = $leave_request->staff->getOrCreateLeaveBalance($leave_request->leave_type_id);
        if ($balance->remaining < $leave_request->total_days) {
            return response()->json(['error' => 'رصيد الإجازة غير كافٍ.'], 422);
        }

        $startDate = Carbon::parse($leave_request->start_date);
        $endDate = Carbon::parse($leave_request->end_date);
        
        $overlapping = LeaveRequest::where('staff_id', $leave_request->staff_id)
            ->where('id', '!=', $leave_request->id)
            ->where('status', 'approved')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function ($q2) use ($startDate, $endDate) {
                      $q2->where('start_date', '<=', $startDate)->where('end_date', '>=', $endDate);
                  });
            })->exists();

        if ($overlapping) {
            return response()->json(['error' => 'لا يمكن الموافقة: يوجد إجازة معتمدة تتداخل مع هذه الفترة.'], 422);
        }

        $leave_request->update([
            'status' => 'approved',
            'workflow_status' => 'approved',
            'approved_by' => $admin->uuid,
            'approved_at' => now(),
        ]);
        $balance->update(['used' => $balance->used + $leave_request->total_days]);

        if ((int)$leave_request->leaveType->is_paid === 0 && $request->filled('total_amount')) {
            $deductionData = [
                'staff_id' => $request->staff_id,
                'title' => $request->title,
                'type' => $request->type,
                'total_amount' => round($request->total_amount, 2),
                'deducted_amount' => 0,
                'remaining_amount' => round($request->total_amount, 2),
                'is_installment' => $request->boolean('is_installment'),
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'reason' => $request->reason,
                'status' => 'active',
                'approved_by' => $admin->uuid,
                'approved_at' => now(),
                'created_by' => $admin->uuid,
            ];
            if ($request->boolean('is_installment')) {
                $deductionData['installments_count'] = $request->installments_count ?? 1;
                $deductionData['installment_value'] = round($request->installment_value ?? 0, 2);
            }
            SalaryDeduction::create($deductionData);
        }

        return response()->json(['success' => __('HR.LeaveRequestApproved')]);
    }

    /**
     * ✅ رفض الطلب
     */
    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->hasPermission('reject_leave_request')) {
            abort(403, __('HR.Unauthorized'));
        }
        
        $canReject = 
            ($admin->hasPermission('review_leave_request') && $leaveRequest->canBeReviewedByDepartment($admin)) ||
            ($admin->hasPermission('approve_leave_request') && $leaveRequest->isPendingHR());
        
        if (!$canReject) abort(403, 'غير مصرح لك برفض هذا الطلب.');
        if (in_array($leaveRequest->workflow_status, ['approved', 'rejected'])) {
            return response()->json(['error' => 'هذا الطلب تم البت فيه مسبقاً.'], 422);
        }

        $leaveRequest->update([
            'status' => 'rejected',
            'workflow_status' => 'rejected',
            'approved_by' => $admin->uuid,
            'approved_at' => now(),
            'department_notes' => $request->department_notes ?? $leaveRequest->department_notes,
        ]);

        return response()->json(['success' => 'تم رفض طلب الإجازة.']);
    }

    /**
     * عرض نموذج طباعة طلب الإجازة
     */
    public function print(LeaveRequest $leaveRequest)
    {
        $this->checkPermission('view_leave_request');
        return view('Admin.AdminControl.HR.LeaveRequests.print', compact('leaveRequest'));
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 دوال مساعدة (اختيارية)
    // ═══════════════════════════════════════════════════════════

    private function notifyDepartmentManager($staffId, $event) { /* ... */ }
    private function notifyHR($event, $leaveRequestId) { /* ... */ }
    private function notifyStaff($staffId, $event) { /* ... */ }
    public function getDepartmentRequests(Request $request) { /* ... */ }
    public function getStats(Request $request) { /* ... */ }
    public function destroy(LeaveRequest $leaveRequest) { /* ... */ }
}