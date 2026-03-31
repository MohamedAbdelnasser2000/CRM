<?php

namespace App\Http\Controllers\Admin\HR\EnskipaRoles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Role;
use App\Models\Permission;

class RolesController extends Controller
{
    /**
     * عرض قائمة الأدوار
     */
    public function rolesIndex()
    {
        $this->authorizeSuperAdmin();

        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('Admin.AdminControl.HR.Roles.index', compact('roles', 'permissions', 'settings'));
    }

    /**
     * إنشاء دور جديد
     */ 
    public function storeRole(Request $request)
    {
        try {
            $this->authorizeSuperAdmin();

            // التحقق من صحة البيانات
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:roles',
                'slug' => 'required|string|max:255|unique:roles|regex:/^[a-z0-9_]+$/',
                'description' => 'nullable|string',
                'permissions' => 'sometimes|array',
                'permissions.*' => 'exists:permissions,id',
            ], [
                'slug.regex' => 'يجب أن يحتوي المعرف على أحرف صغيرة وأرقام وشرطات سفلية فقط.',
            ]);

            // إنشاء الدور
            $role = Role::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'description' => $validated['description'] ?? null,
                'is_default' => false, // تأكد من تمرير قيمة لـ is_default
            ]);

            // مزامنة الصلاحيات
            $permissionIds = $validated['permissions'] ?? [];
            $role->permissions()->sync($permissionIds);

            return redirect()->back()->with('success', 'تم إنشاء الدور بنجاح.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // أخطاء التحقق (نادراً ما تصل هنا لأن validate() يعيد تلقائياً)
            \Log::error('Validation error in storeRole: ' . $e->getMessage());
            return redirect()->back()->withErrors($e->errors())->withInput();

        } catch (\Illuminate\Database\QueryException $e) {
            // أخطاء قاعدة البيانات (مثل الـ unique constraint أو missing column)
            \Log::error('Database error in storeRole: ' . $e->getMessage());
            $errorMessage = 'خطأ في قاعدة البيانات: ';
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                $errorMessage .= 'الاسم أو المعرف مستخدم بالفعل.';
            } elseif (str_contains($e->getMessage(), 'Field') && str_contains($e->getMessage(), "doesn't have a default value")) {
                $errorMessage .= 'عمود مطلوب غير مُمرَّر (مثل is_default).';
            } else {
                $errorMessage .= 'يرجى مراجعة السجلات الفنية.';
            }
            return redirect()->back()->with('error', $errorMessage)->withInput();

        } catch (\Exception $e) {
            // أي خطأ آخر
            \Log::error('Unexpected error in storeRole: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
            return redirect()->back()->with('error', 'حدث خطأ غير متوقع أثناء إنشاء الدور.')->withInput();
        }
    }

    /**
     * تحديث دور موجود
     */
    public function updateRole(Request $request, Role $role)
    { 
        $this->authorizeSuperAdmin();

        if ($role->slug === 'super_admin') {
            return redirect()->back()->with('error', 'لا يمكن تعديل دور المدير العام.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'slug' => 'required|string|max:255|unique:roles,slug,' . $role->id . '|regex:/^[a-z0-9_]+$/',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ], [
            'slug.regex' => 'يجب أن يحتوي المعرف على أحرف صغيرة وأرقام وشرطات سفلية فقط.',
        ]);

        $role->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);

        $permissionIds = $request->input('permissions', []);
        $role->permissions()->sync($permissionIds);

        return redirect()->back()->with('success', 'تم تحديث الدور بنجاح.');
    }

    /**
     * حذف دور
     */
    public function destroyRole(Role $role)
    {
        $this->authorizeSuperAdmin();

        if ($role->slug === 'super_admin') {
            return redirect()->back()->with('error', 'لا يمكن حذف دور المدير العام.');
        }

        // منع حذف الأدوار التي لها مستخدمين مرتبطين
        if ($role->admins()->count() > 0) {
            return redirect()->back()->with('error', 'لا يمكن حذف هذا الدور لأنه مرتبط بمستخدمين.');
        }

        $role->delete();

        return redirect()->back()->with('success', 'تم حذف الدور بنجاح.');
    }

    /**
     * التحقق من أن المستخدم الحالي هو Super Admin
     */
    // استبدل هذه الدالة
    private function authorizeSuperAdmin()
    {
        $user = Auth::guard('admin')->user();
        // تحقق من الصلاحية بدل Super Admin
        if (!$user || !$user->hasPermission('view_roles')) {
            abort(403, 'غير مسموح. يجب أن تمتلك صلاحية عرض الصلاحيات.');
        }
    }
}