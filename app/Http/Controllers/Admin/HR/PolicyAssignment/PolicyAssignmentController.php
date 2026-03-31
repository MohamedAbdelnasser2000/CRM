<?php

namespace App\Http\Controllers\Admin\HR\PolicyAssignment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Staff;
use App\Models\Department;
use App\Models\AttendancePolicy;
use App\Models\PolicyAssignment;

class PolicyAssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasPermission('view_policy_assignments')) {
                abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
            }
            return $next($request);
        });
    }

    /**
     * عرض قائمة التعيينات (مع دعم الفلترة بين الموظفين والأقسام)
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type', 'staff');

        if ($type === 'staff') {
            $items = Staff::with('department', 'attendancePolicyAssignment.policy')
                ->when($search, fn($q) => $q->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                          ->orWhere('last_name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                }))
                ->paginate(20);
        } else {
            $items = Department::with('attendancePolicyAssignment.policy')
                ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
                ->paginate(20);
        }

        $policies = AttendancePolicy::all();

        return view('Admin.AdminControl.HR.PolicyAssignments.index', compact('items', 'policies', 'type', 'search'));
    }

    /**
     * عرض نموذج إنشاء تعيين جديد (اختيار كيان + سياسة)
     */
    
/**
 * عرض نموذج إنشاء تعيين جديد
 */
public function create(Request $request)
{
    $type = $request->get('type', 'staff');
    $search = $request->get('search', '');

    if ($type === 'staff') {
        $entities = Staff::when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('first_name')
            ->get(); // ← get() بدل paginate()
    } else {
        $entities = Department::when($search, function ($query) use ($search) {
                return $query->where('name_en', 'like', "%{$search}%");
            })
            ->orderBy('name_en')
            ->get(); // ← get() بدل paginate()
    }

    $policies = AttendancePolicy::all();

    return view('Admin.AdminControl.HR.PolicyAssignments.create', compact('entities', 'policies', 'type', 'search'));
}

    /**
     * حفظ تعيين جديد
     */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'policy_id' => 'required|uuid|exists:attendance_policies,id',
        'assignable_id' => 'required|uuid',
        'assignable_type' => 'required|string',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    // تحويل القيم البسيطة إلى أسماء فئات كاملة
    $allowedTypes = [
        'staff' => Staff::class,
        'department' => Department::class,
    ];

    $assignableType = $request->assignable_type;

    // إذا أُرسلت قيمة بسيطة (مثل 'staff')، حوّلها
    if (array_key_exists($assignableType, $allowedTypes)) {
        $assignableType = $allowedTypes[$assignableType];
    }

    // التحقق من أن النوع مسموح به
    if (!in_array($assignableType, [Staff::class, Department::class])) {
        return back()->withErrors(['assignable_type' => 'Invalid assignable type.']);
    }

    // التحقق من وجود الكيان
    if (!$assignableType::find($request->assignable_id)) {
        return back()->withErrors(['assignable_id' => 'Entity not found.']);
    }

    // الحفظ
    PolicyAssignment::updateOrCreate(
        [
            'assignable_id' => $request->assignable_id,
            'assignable_type' => $assignableType, // ← يجب أن يكون "App\Models\Staff"
        ],
        [
            'policy_id' => $request->policy_id,
        ]
    );

    // للـ AJAX
    if ($request->ajax()) {
        return response()->json(['success' => __('HR.AssignmentSuccess')]);
    }

    return redirect()->route('HR.manager.policy-assignments.index')
                     ->with('success', __('HR.AssignmentSuccess'));
}
    /**
     * عرض نموذج تعديل تعيين موجود
     */
    public function edit(PolicyAssignment $assignment)
    {
        $policies = AttendancePolicy::all();
        $entity = $assignment->assignable;

        return view('Admin.AdminControl.HR.PolicyAssignments.edit', compact('assignment', 'policies', 'entity'));
    }

    /**
     * تحديث التعيين
     */
    public function update(Request $request, PolicyAssignment $assignment)
    {
        $validator = Validator::make($request->all(), [
            'policy_id' => 'required|uuid|exists:attendance_policies,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $assignment->update(['policy_id' => $request->policy_id]);

        return redirect()->route('HR.manager.policy-assignments.index')
                         ->with('success', 'تم تحديث تعيين سياسة الحضور بنجاح.');
    }

    /**
     * حذف التعيين (يعادل remove)
     */
    public function destroy(PolicyAssignment $assignment)
    {
        $assignment->delete();

        return redirect()->route('HR.manager.policy-assignments.index')
                         ->with('success', 'تم إلغاء تعيين سياسة الحضور. سيتم تطبيق السياسة الافتراضية.');
    }
}