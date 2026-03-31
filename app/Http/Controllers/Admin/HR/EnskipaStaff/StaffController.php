<?php

namespace App\Http\Controllers\Admin\HR\EnskipaStaff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

use App\Exports\StaffTemplateExport;
use App\Exports\StaffExport;
use App\Imports\StaffImport;
use App\Models\Staff;
use App\Models\Department;
use App\Models\Role;
use App\Models\Admin;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff with optional department filter and export.
     */
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $departments = Department::active()->orderBy('name_ar')->get();

        $query = Staff::with(['department', 'role', 'adminAccount', 'salaryStructure']);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }

        $staff = $query->latest()->paginate(15)->withQueryString();

        if ($request->has('export')) {
            $deptId = $request->department_id ?: null;
            return Excel::download(new StaffExport($deptId), 'staff_list.xlsx');
        }

        return view('Admin.AdminControl.HR.EnskipaStaff.index', compact('staff', 'departments'));
    }

    /**
     * Import staff from Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            DB::transaction(function () use ($request) {
                Excel::import(new StaffImport, $request->file('file'));
            });
            return back()->with('success', __('HR.StaffImportedSuccessfully'));
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errors = [];
            foreach ($failures as $failure) {
                $errors[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
            }
            return back()->withErrors(['file' => __('HR.ImportFailed') . ': ' . implode('; ', $errors)]);
        } catch (\Exception $e) {
            \Log::error('Staff import failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withErrors(['file' => __('HR.ImportFailed') . ': ' . $e->getMessage()]);
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new StaffTemplateExport, 'staff_import_template.xlsx');
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin->can('create_staff', Staff::class)) {
            abort(403, __('HR.Unauthorized'));
        }
        $departments = Department::active()->with('children')->get();
        $roles = Role::where('name', '!=', 'Super Admin')->get();

        return view('Admin.AdminControl.HR.EnskipaStaff.create', compact('departments', 'roles'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin->can('create_staff', Staff::class)) {
            abort(403, __('HR.Unauthorized'));
        }

        // ✅ التحقق من بيانات الموظف الأساسية (بدون حقول الراتب)
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('staff', 'email'),
                Rule::unique('admins', 'email')
            ],
            'emailnotifi' => [
                'nullable', 'email', 'max:255',
                Rule::unique('admins', 'emailnotifi')
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:male,female'],
            'position' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'hire_date' => ['required', 'date', 'before_or_equal:today'],
            'employment_type' => ['required', 'in:full_time,part_time,contractor'],
            'department_id' => ['nullable', 'exists:departments,id'],
            // ❌ تم إزالة: salary_type, salary_amount
            'has_system_access' => ['nullable', 'boolean'],
            'role_id' => [
                'nullable',
                'required_if:has_system_access,1',
                'exists:roles,id'
            ],
            // ✅ التحقق من هيكل الراتب (مصفوفة منفصلة)
            'salary_structure' => ['nullable', 'array'],
            'salary_structure.basic_salary' => ['required_with:salary_structure', 'numeric', 'min:0'],
            'salary_structure.payment_frequency' => ['required_with:salary_structure', 'in:hourly,daily,weekly,monthly'],
            'salary_structure.housing_allowance' => ['nullable', 'numeric', 'min:0'],
            'salary_structure.transport_allowance' => ['nullable', 'numeric', 'min:0'],
            'salary_structure.other_allowances' => ['nullable', 'numeric', 'min:0'],
            'salary_structure.fixed_deductions' => ['nullable', 'numeric', 'min:0'],
            'salary_structure.expected_days_per_period' => ['nullable', 'integer', 'min:1', 'max:31'],
            'salary_structure.notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            // 📸 معالجة الصورة
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars/', 'public');
            }

            // 🔢 توليد employee_number فريد
            $employeeNumber = $this->generateEmployeeNumber();

            // 👤 إنشاء سجل الموظف (بدون بيانات الراتب)
            $staff = Staff::create([
                'employee_number' => $employeeNumber,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'gender' => $validated['gender'],
                'position' => $validated['position'] ?? null,
                'avatar' => $avatarPath,
                'hire_date' => $validated['hire_date'],
                'employment_type' => $validated['employment_type'],
                'department_id' => $validated['department_id'] ?? null,
                // ❌ تم إزالة: salary_type, salary_amount
                'has_system_access' => $validated['has_system_access'] ?? false,
                'role_id' => ($validated['has_system_access'] ?? false) ? $validated['role_id'] : null,
            ]);

            // 🔄 تحديث employee_count في القسم
            if ($staff->department_id) {
                $staff->department->increment('employee_count');
            }

            // 💰 إنشاء هيكل الراتب إذا تم إدخال بيانات
            if (!empty($validated['salary_structure']) && !empty($validated['salary_structure']['basic_salary'])) {
                $this->createSalaryStructure($staff, $validated['salary_structure']);
            }

            // 🔲 إنشاء QR Code للموظف
            $this->generateStaffQrCode($staff);

            // 🔐 إنشاء حساب نظام إذا طُلب
            if ($validated['has_system_access'] ?? false) {
                $admin = $this->createAdminAccount($staff, $validated, $avatarPath);
                
                if (!empty($validated['role_id'])) {
                    $role = Role::findOrFail($validated['role_id']);
                    $admin->roles()->sync([$validated['role_id']]);
                }
            }
        });

        return redirect()
            ->route('HR.manager.staff.index')
            ->with('success', __('HR.StaffCreatedSuccessfully', [
                'name' => $validated['first_name'] . ' ' . $validated['last_name']
            ]));
    }
/**
 * ✅ إنشاء هيكل راتب جديد للموظف
 */
private function createSalaryStructure(Staff $staff, array $salaryData): void
{
    try {
        $admin = Auth::guard('admin')->user();
        
        \App\Models\SalaryStructure::create([
            'staff_id' => $staff->id,
            'basic_salary' => $salaryData['basic_salary'] ?? 0,
            'payment_frequency' => $salaryData['payment_frequency'] ?? 'monthly',
            'housing_allowance' => $salaryData['housing_allowance'] ?? 0,
            'transport_allowance' => $salaryData['transport_allowance'] ?? 0,
            'other_allowances' => $salaryData['other_allowances'] ?? 0,
            'fixed_deductions' => $salaryData['fixed_deductions'] ?? 0,
            'expected_days_per_period' => $salaryData['expected_days_per_period'] ?? 30,
            'notes' => $salaryData['notes'] ?? null,
            'is_active' => true,
            'created_by' => $admin->uuid ?? null,
            'updated_by' => $admin->uuid ?? null,
        ]);
        
        \Log::info('Salary structure created', [
            'staff_id' => $staff->id,
            'basic_salary' => $salaryData['basic_salary'] ?? 0
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Failed to create salary structure', [
            'staff_id' => $staff->id,
            'error' => $e->getMessage()
        ]);
        // لا نوقف العملية إذا فشل إنشاء هيكل الراتب
    }
}
    /**
     * Display the specified staff member with attendance calendar
     */
    public function show(string $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin->can('view_staff', Staff::class)) {
            abort(403, __('HR.Unauthorized'));
        }

        $staff = Staff::with([
            'department',
            'role',
            'adminAccount',
            'salaryStructure',
            'payslips' => function ($q) { $q->latest()->limit(5); },
            'attendances' => function ($q) { $q->latest()->limit(10); }
        ])->findOrFail($id);

        $year = request('year', now()->year);
        $month = request('month', now()->month);
        
        $calendarData = $this->getAttendanceCalendar($staff, $year, $month);

        return view('Admin.AdminControl.HR.EnskipaStaff.show', 
            compact('staff', 'calendarData', 'year', 'month'));
    }

    /**
     * 🔹 دالة مساعدة: بناء بيانات التقويم للحضور والغياب والإجازات
     */
    private function getAttendanceCalendar(Staff $staff, int $year, int $month): array
    {
        $firstDay = \Carbon\Carbon::create($year, $month, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        
        $attendances = \App\Models\StaffAttendance::where('staff_id', $staff->id)
            ->whereBetween('attendance_date', [$firstDay->toDateString(), $lastDay->toDateString()])
            ->pluck('status', 'attendance_date')
            ->toArray();
        
        $leaves = \App\Models\LeaveRequest::where('staff_id', $staff->id)
            ->where('status', 'approved')
            ->where(function($q) use ($firstDay, $lastDay) {
                $q->whereBetween('start_date', [$firstDay, $lastDay])
                  ->orWhereBetween('end_date', [$firstDay, $lastDay])
                  ->orWhere(function($sub) use ($firstDay, $lastDay) {
                      $sub->where('start_date', '<=', $firstDay)
                          ->where('end_date', '>=', $lastDay);
                  });
            })
            ->with('leaveType')
            ->get();
        
        $holidays = \App\Models\Holiday::where(function($q) use ($firstDay, $lastDay) {
            $q->whereBetween('date', [$firstDay, $lastDay])
            ->orWhere(function($sub) use ($firstDay, $lastDay) {
                $sub->where('is_recurring', true)
                    ->whereMonth('date', $firstDay->month)
                    ->whereDay('date', $firstDay->day);
            });
        })->get()->pluck('name', 'date')->toArray();
        
        $days = [];
        $current = $firstDay->copy();
        
        while ($current->lte($lastDay)) {
            $dateStr = $current->toDateString();
            $dayNum = $current->day;
            $dayName = $current->dayName;
            $isToday = $current->isToday();
            $isWeekend = in_array($current->dayOfWeek, [0, 6]);
            
            $status = null;
            $badgeClass = 'bg-secondary';
            $tooltip = '';
            $isPaid = false;
            
            if (isset($holidays[$dateStr])) {
                $status = 'holiday';
                $badgeClass = 'bg-secondary';
                $tooltip = '🎉 ' . $holidays[$dateStr];
                $isPaid = true;
            }
            elseif ($leaves->contains(function($leave) use ($current) {
                return $current->between($leave->start_date, $leave->end_date);
            })) {
                $leave = $leaves->first(function($l) use ($current) {
                    return $current->between($l->start_date, $l->end_date);
                });
                $status = 'on_leave';
                $badgeClass = 'bg-info';
                $tooltip = '📅 ' . ($leave->leaveType?->name_ar ?? __('HR.Leave'));
                $isPaid = $leave->leaveType?->is_paid ?? false;
            }
            elseif (isset($attendances[$dateStr])) {
                $attStatus = $attendances[$dateStr];
                $status = $attStatus;
                
                $badges = [
                    'present' => 'bg-success',
                    'late' => 'bg-warning text-dark',
                    'absent' => 'bg-danger',
                    'on_leave' => 'bg-info',
                    'holiday' => 'bg-secondary',
                ];
                $badgeClass = $badges[$attStatus] ?? 'bg-secondary';
                
                $labels = [
                    'present' => '✅ ' . __('HR.Present'),
                    'late' => '⚠️ ' . __('HR.Late'),
                    'absent' => '❌ ' . __('HR.Absent'),
                    'on_leave' => '📅 ' . __('HR.OnLeave'),
                    'holiday' => '🎉 ' . __('HR.Holiday'),
                ];
                $tooltip = $labels[$attStatus] ?? $attStatus;
                $isPaid = $attStatus !== 'absent';
            }
            elseif ($current->isFuture()) {
                $status = 'future';
                $badgeClass = 'bg-light text-muted border';
                $tooltip = '🔮 ' . __('HR.FutureDate');
            }
            else {
                $status = 'absent';
                $badgeClass = 'bg-danger';
                $tooltip = '❌ ' . __('HR.Absent');
                $isPaid = false;
            }
            
            $days[$dayNum] = [
                'date' => $dateStr,
                'day_num' => $dayNum,
                'day_name' => $dayName,
                'is_today' => $isToday,
                'is_weekend' => $isWeekend,
                'status' => $status,
                'badge_class' => $badgeClass,
                'tooltip' => $tooltip,
                'is_paid' => $isPaid,
            ];
            
            $current->addDay();
        }
        
        $stats = [
            'present' => collect($attendances)->filter(fn($s) => $s === 'present')->count(),
            'late' => collect($attendances)->filter(fn($s) => $s === 'late')->count(),
            'absent' => collect($attendances)->filter(fn($s) => $s === 'absent')->count(),
            'on_leave' => $leaves->sum(function($l) use ($firstDay, $lastDay) {
                return $firstDay->copy()->max($l->start_date)
                    ->diffInDays($lastDay->copy()->min($l->end_date)) + 1;
            }),
            'total_days' => $lastDay->day,
            'worked_days' => collect($attendances)->filter(fn($s) => in_array($s, ['present', 'late']))->count(),
        ];
        
        return [
            'days' => $days,
            'stats' => $stats,
            'month_name' => $firstDay->monthName,
            'year' => $year,
            'month' => $month,
            'first_day_offset' => $firstDay->dayOfWeek,
        ];
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(string $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin->can('edit_staff', Staff::class)) {
            abort(403, __('HR.Unauthorized'));
        }

        $staff = Staff::with(['department', 'role', 'adminAccount'])->findOrFail($id);
        $departments = Department::active()->orderBy('name_ar')->get();
        $roles = Role::where('name', '!=', 'Super Admin')->get();

        return view('Admin.AdminControl.HR.EnskipaStaff.edit', compact('staff', 'departments', 'roles'));
    }

    /**
     * Update the specified staff member in storage.
     */
    /**
 * Update the specified staff member in storage.
 */
public function update(Request $request, string $id)
{
    $admin = Auth::guard('admin')->user();
    if (!$admin->can('edit_staff', Staff::class)) {
        abort(403, __('HR.Unauthorized'));
    }

    $staff = Staff::findOrFail($id);
    $oldDepartmentId = $staff->department_id;

    // ✅ التحقق من البيانات (بدون حقول الراتب القديمة)
    $validated = $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => [
            'required', 'email', 'max:255',
            Rule::unique('staff', 'email')->ignore($staff->id),
            Rule::unique('admins', 'email')->ignore($staff->admin_id, 'uuid')
        ],
        'emailnotifi' => [
            'nullable', 'email', 'max:255',
            Rule::unique('admins', 'emailnotifi')->ignore($staff->admin_id, 'uuid')
        ],
        'phone' => ['nullable', 'string', 'max:20'],
        'gender' => ['required', 'in:male,female'],
        'position' => ['nullable', 'string', 'max:100'],
        'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        'hire_date' => ['required', 'date', 'before_or_equal:today'],
        'employment_type' => ['required', 'in:full_time,part_time,contractor'],
        'department_id' => ['nullable', 'exists:departments,id'],
        // ❌ تم إزالة: salary_type, salary_amount
        'has_system_access' => ['nullable', 'boolean'],
        'role_id' => [
            'nullable',
            'required_if:has_system_access,1',
            'exists:roles,id'
        ],
        // ✅ التحقق من هيكل الراتب (مصفوفة منفصلة)
        'salary_structure' => ['nullable', 'array'],
        'salary_structure.basic_salary' => ['nullable', 'numeric', 'min:0'],
        'salary_structure.payment_frequency' => ['nullable', 'in:hourly,daily,weekly,monthly'],
        'salary_structure.housing_allowance' => ['nullable', 'numeric', 'min:0'],
        'salary_structure.transport_allowance' => ['nullable', 'numeric', 'min:0'],
        'salary_structure.other_allowances' => ['nullable', 'numeric', 'min:0'],
        'salary_structure.fixed_deductions' => ['nullable', 'numeric', 'min:0'],
        'salary_structure.expected_days_per_period' => ['nullable', 'integer', 'min:1', 'max:31'],
        'salary_structure.notes' => ['nullable', 'string', 'max:500'],
    ]);

    DB::transaction(function () use ($staff, $request, $validated, $oldDepartmentId) {
        // 📸 معالجة الصورة الجديدة
        $avatarPath = $staff->avatar;
        if ($request->hasFile('avatar')) {
            if ($staff->avatar && Storage::disk('public')->exists($staff->avatar)) {
                Storage::disk('public')->delete($staff->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars/', 'public');
        }

        // 🔄 تحديث بيانات الموظف الأساسية (بدون الراتب)
        $staff->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'gender' => $validated['gender'],
            'position' => $validated['position'] ?? null,
            'avatar' => $avatarPath,
            'hire_date' => $validated['hire_date'],
            'employment_type' => $validated['employment_type'],
            'department_id' => $validated['department_id'] ?? null,
            // ❌ تم إزالة: salary_type, salary_amount
            'has_system_access' => $validated['has_system_access'] ?? false,
            'role_id' => ($validated['has_system_access'] ?? false) ? $validated['role_id'] : null,
        ]);

        // 🔄 تحديث employee_count إذا تغير القسم
        if ($oldDepartmentId !== $validated['department_id']) {
            if ($oldDepartmentId) {
                Department::where('id', $oldDepartmentId)->decrement('employee_count');
            }
            if ($validated['department_id']) {
                Department::where('id', $validated['department_id'])->increment('employee_count');
            }
        }

        // 💰 تحديث هيكل الراتب إذا وُجدت بيانات
        if (!empty($validated['salary_structure']) && !empty($validated['salary_structure']['basic_salary'])) {
            $this->updateOrCreateSalaryStructure($staff, $validated['salary_structure']);
        }

        // 🔐 التعامل مع حساب النظام
        $this->handleSystemAccess($staff, $validated, $avatarPath);
    });

    return redirect()
        ->route('HR.manager.staff.index')
        ->with('success', __('HR.StaffUpdatedSuccessfully', [
            'name' => $validated['first_name'] . ' ' . $validated['last_name']
        ]));
}

/**
 * ✅ تحديث أو إنشاء هيكل راتب للموظف
 */
private function updateOrCreateSalaryStructure(Staff $staff, array $salaryData): void
{
    try {
        $admin = Auth::guard('admin')->user();
        $salaryStructure = $staff->salaryStructure;
        
        $payload = [
            'basic_salary' => $salaryData['basic_salary'] ?? 0,
            'payment_frequency' => $salaryData['payment_frequency'] ?? 'monthly',
            'housing_allowance' => $salaryData['housing_allowance'] ?? 0,
            'transport_allowance' => $salaryData['transport_allowance'] ?? 0,
            'other_allowances' => $salaryData['other_allowances'] ?? 0,
            'fixed_deductions' => $salaryData['fixed_deductions'] ?? 0,
            'expected_days_per_period' => $salaryData['expected_days_per_period'] ?? 30,
            'notes' => $salaryData['notes'] ?? null,
            'updated_by' => $admin->uuid ?? null,
        ];
        
        if ($salaryStructure) {
            // تحديث الهيكل الحالي
            $salaryStructure->update($payload);
            \Log::info('Salary structure updated', ['staff_id' => $staff->id]);
        } else {
            // إنشاء هيكل جديد
            \App\Models\SalaryStructure::create(array_merge($payload, [
                'staff_id' => $staff->id,
                'is_active' => true,
                'created_by' => $admin->uuid ?? null,
            ]));
            \Log::info('Salary structure created', ['staff_id' => $staff->id]);
        }
        
    } catch (\Exception $e) {
        \Log::error('Failed to update/create salary structure', [
            'staff_id' => $staff->id,
            'error' => $e->getMessage()
        ]);
    }
}

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(string $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin->can('delete_staff', Staff::class)) {
            abort(403, __('HR.Unauthorized'));
        }

        $staff = Staff::with('department')->findOrFail($id);

        DB::transaction(function () use ($staff) {
            if ($staff->avatar && Storage::disk('public')->exists($staff->avatar)) {
                Storage::disk('public')->delete($staff->avatar);
            }

            if ($staff->employee_number) {
                $qrPath = 'qr_codes/' . $staff->employee_number . '.png';
                if (Storage::disk('public')->exists($qrPath)) {
                    Storage::disk('public')->delete($qrPath);
                }
            }

            if ($staff->admin_id) {
                Admin::where('uuid', $staff->admin_id)->update(['is_active' => false]);
            }

            if ($staff->department_id) {
                $staff->department->decrement('employee_count');
            }

            $staff->delete();
        });

        return redirect()
            ->route('HR.manager.staff.index')
            ->with('success', __('HR.StaffDeletedSuccessfully', ['name' => $staff->full_name]));
    }

    // ═════════════════════════════════════════════════════════════
    // 🔧 Helper Methods
    // ═════════════════════════════════════════════════════════════

    /**
     * توليد employee_number فريد بصيغة: EMP-YYYY-XXXXX
     */
    private function generateEmployeeNumber(): string
    {
        $year = date('Y');
        $prefix = "EMP-{$year}-";
        
        do {
            $random = str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);
            $candidate = $prefix . $random;
        } while (Staff::where('employee_number', $candidate)->withTrashed()->exists());
        
        return $candidate;
    }

    /**
     * ✅ إنشاء QR Code للموظف - دالة تعمل 100% بدون أي مكتبات أو إضافات
     * 
     * المتطلبات المحققة:
     * - البيانات في الـ QR: employee_number فقط
     * - اسم الملف: first_name_last_name.png (مع معالجة الأحرف الخاصة)
     * - المسار: storage/app/public/qr_codes/
     * - تسجيل أي خطأ في laravel.log مع تفاصيل كاملة
     * - لا يعتمد على imagick أو أي إضافات PHP
     */
    private function generateStaffQrCode(Staff $staff): void
    {
        try {
            // ✅ التحقق من وجود employee_number
            if (empty($staff->employee_number)) {
                Log::warning('Cannot generate QR: employee_number is empty', [
                    'staff_id' => $staff->id,
                    'name' => $staff->full_name ?? ($staff->first_name . ' ' . $staff->last_name)
                ]);
                return;
            }

            // ✅ تحديد مسار الحفظ
            $qrDir = storage_path('app/public/qr_codes');
            if (!is_dir($qrDir)) {
                mkdir($qrDir, 0755, true);
            }

            // ✅ توليد اسم الملف من اسم الموظف (مع إزالة الأحرف الخاصة لمنع مشاكل النظام)
            $firstName = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($staff->first_name));
            $lastName = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($staff->last_name));
            $baseFileName = strtolower(trim($firstName . '_' . $lastName));
            
            // إذا كان الاسم فارغاً بعد التنظيف، نستخدم employee_number
            if (empty($baseFileName)) {
                $baseFileName = 'staff_' . $staff->employee_number;
            }
            
            $fileName = $baseFileName . '.png';
            $filePath = $qrDir . '/' . $fileName;
            
            // ✅ منع التعارض: إضافة رقم إذا كان الملف موجوداً مسبقاً
            $counter = 1;
            while (file_exists($filePath)) {
                $fileName = $baseFileName . '_' . $counter . '.png';
                $filePath = $qrDir . '/' . $fileName;
                $counter++;
            }

            // ✅ توليد الـ QR عبر API خارجي (لا يعتمد على أي مكتبات أو إضافات PHP)
            $qrData = urlencode($staff->employee_number);
            
            // API رئيسي
            $qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={$qrData}&ecc=H&format=png&margin=10";
            
            // إعداد context لتحسين التعامل مع الطلبات
            $context = stream_context_create([
                'http' => [
                    'timeout' => 30,
                    'user_agent' => 'Enskipa-CRM/1.0',
                    'ignore_errors' => true
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ]
            ]);
            
            $qrContent = @file_get_contents($qrApiUrl, false, $context);
            
            // ✅ محاولة API بديل إذا فشل الأول
            if ($qrContent === false || empty($qrContent) || strlen($qrContent) < 100) {
                $backupApiUrl = "https://quickchart.io/qr?size=300&data={$qrData}&ecc=H&format=png&margin=10";
                $qrContent = @file_get_contents($backupApiUrl, false, $context);
            }
            
            // ✅ التحقق النهائي من نجاح جلب المحتوى
            if ($qrContent === false || empty($qrContent) || strlen($qrContent) < 100) {
                throw new \Exception('Failed to fetch QR image from any API - content invalid or empty');
            }

            // ✅ حفظ الملف
            $bytesWritten = file_put_contents($filePath, $qrContent);
            
            if ($bytesWritten === false || $bytesWritten === 0) {
                throw new \Exception('Failed to write QR file to disk');
            }

            // ✅ التحقق من أن الملف صالح (صورة PNG)
            $imageInfo = @getimagesize($filePath);
            if ($imageInfo === false || $imageInfo['mime'] !== 'image/png') {
                throw new \Exception('Generated file is not a valid PNG image');
            }

            // ✅ تسجيل النجاح
            Log::info('✅ QR Code generated successfully via API', [
                'staff_id' => $staff->id,
                'employee_number' => $staff->employee_number,
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_size' => filesize($filePath) . ' bytes'
            ]);

        } catch (\Exception $e) {
            // ✅ تسجيل أي خطأ في laravel.log مع تفاصيل كاملة للتشخيص
            Log::error('❌ Failed to generate QR Code for staff', [
                'staff_id' => $staff->id ?? 'unknown',
                'employee_number' => $staff->employee_number ?? 'unknown',
                'name' => $staff->full_name ?? ($staff->first_name . ' ' . $staff->last_name) ?? 'unknown',
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * إنشاء حساب Admin للموظف
     */
    private function createAdminAccount(Staff $staff, array $validated, ?string $avatarPath): Admin
    {
        $admin = Admin::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'emailnotifi' => $validated['emailnotifi'] ?? $validated['email'],
            'password' => Hash::make('Enskipa123!'),
            'is_active' => true,
            'gender' => $validated['gender'],
            'phone' => $validated['phone'] ?? '',
            'position' => 'Staff',
            'avatar' => $avatarPath,
            'created_by' => Auth::guard('admin')->user()->uuid ?? null,
        ]);

        $staff->update(['admin_id' => $admin->uuid]);

        return $admin;
    }

    /**
     * التعامل مع تفعيل/إلغاء حساب النظام للموظف
     */
    private function handleSystemAccess(Staff $staff, array $validated, ?string $avatarPath): void
    {
        $hasAccess = $validated['has_system_access'] ?? false;

        if ($hasAccess) {
            if (!$staff->admin_id) {
                $this->createAdminAccount($staff, $validated, $avatarPath);
            } else {
                $admin = Admin::where('uuid', $staff->admin_id)->first();
                if ($admin) {
                    $admin->update([
                        'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                        'email' => $validated['email'],
                        'emailnotifi' => $validated['emailnotifi'] ?? $validated['email'],
                        'phone' => $validated['phone'] ?? '',
                        'gender' => $validated['gender'],
                        'position' => 'Staff',
                        'avatar' => $avatarPath,
                        'is_active' => true,
                    ]);
                }
            }

            if (!empty($validated['role_id'])) {
                $admin = $staff->adminAccount;
                if ($admin) {
                    $role = Role::findOrFail($validated['role_id']);
                    $admin->roles()->sync([$validated['role_id']]);
                }
            }
        } else {
            if ($staff->admin_id) {
                Admin::where('uuid', $staff->admin_id)->update(['is_active' => false]);
                $staff->update(['admin_id' => null, 'role_id' => null]);
            }
        }
    }
}