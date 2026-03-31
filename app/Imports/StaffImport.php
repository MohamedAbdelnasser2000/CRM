<?php

namespace App\Imports;

use App\Models\Staff;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class StaffImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // تجاهل الصفوف الفارغة
        if (empty($row['first_name']) && empty($row['last_name']) && empty($row['email'])) {
            return null;
        }

        return DB::transaction(function () use ($row) {
            // التحقق من وجود البريد في staff أو admins
            $existingStaff = Staff::where('email', $row['email'])->first();
            $existingAdmin = Admin::where('email', $row['email'])->first();

            if ($existingStaff || $existingAdmin) {
                // يمكنك اختيار تخطي أو تحديث — هنا نختار التخطي لتجنب التكرار
                return null;
            }

            $hasSystemAccess = filter_var($row['has_system_access'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $roleId = !empty($row['role_id']) ? (int) $row['role_id'] : null;

            // التحقق من صلاحية role_id إذا طُلب
            if ($hasSystemAccess && $roleId) {
                $role = Role::find($roleId);
                if (!$role) {
                    throw new \Exception("Invalid role_id: {$roleId}");
                }
            }

            // إنشاء الموظف
            $staff = Staff::create([
                'first_name' => $row['first_name'],
                'last_name' => $row['last_name'],
                'email' => $row['email'],
                'phone' => $row['phone'] ?? null,
                'gender' => $row['gender'] ?? 'male',
                'position' => $row['position'] ?? null,
                'hire_date' => $row['hire_date'] ?? now()->toDateString(),
                'employment_type' => $row['employment_type'] ?? 'full_time',
                'department_id' => !empty($row['department_id']) ? (int) $row['department_id'] : null,
                'salary_type' => $row['salary_type'] ?? 'monthly',
                'salary_amount' => $row['salary_amount'] ?? 0,
                'has_system_access' => $hasSystemAccess,
                'role_id' => $hasSystemAccess ? $roleId : null,
                'admin_id' => null, // سيتم تحديثه لاحقًا
            ]);

            // إنشاء حساب نظام إذا لزم الأمر
            if ($hasSystemAccess) {
                $admin = Admin::create([
                    'name' => trim($row['first_name'] . ' ' . $row['last_name']),
                    'email' => $row['email'],
                    'emailnotifi' => $row['emailnotifi'] ?? $row['email'],
                    'password' => Hash::make('Enskipa123!'), // كلمة مرور افتراضية
                    'is_active' => true,
                    'gender' => $row['gender'] ?? 'male',
                    'phone' => $row['phone'] ?? '',
                    'position' => 'Staff', // كما في store
                    'created_by' => auth('admin')->check() ? auth('admin')->user()->uuid : null,
                ]);

                // ربط الموظف بالحساب
                $staff->update(['admin_id' => $admin->uuid]);

                // تعيين الدور
                if ($roleId) {
                    $admin->assignRole($roleId);
                }
            }

            return $staff; // لا يُستخدم فعليًا في Import، لكنه مطلوب من الواجهة
        });
    }

    /**
     * قواعد التحقق
     */
    public function rules(): array
    {
        return [
            '*.first_name' => 'required|string|max:100',
            '*.last_name' => 'required|string|max:100',
            '*.email' => [
                'required',
                'email',
                Rule::unique('staff', 'email'),
                Rule::unique('admins', 'email'),
            ],
            '*.emailnotifi' => 'nullable|email|unique:admins,emailnotifi',
            '*.phone' => 'nullable|string|max:20',
            '*.gender' => 'required|in:male,female',
            '*.position' => 'nullable|string|max:100',
            '*.hire_date' => 'required|date|before_or_equal:today',
            '*.employment_type' => 'required|in:full_time,part_time,contractor',
            '*.department_id' => 'nullable|exists:departments,id',
            '*.salary_type' => 'required|in:hourly,daily,weekly,monthly',
            '*.salary_amount' => 'required|numeric|min:0',
            '*.has_system_access' => 'nullable|boolean',
            '*.role_id' => 'nullable|required_if:*.has_system_access,1|exists:roles,id',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.email.unique' => 'The email :input is already used in staff or admin accounts.',
            '*.emailnotifi.unique' => 'The notification email :input is already used.',
        ];
    }
}