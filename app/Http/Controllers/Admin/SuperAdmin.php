<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\Role;
use App\Models\Permission;    
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SuperAdmin extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.profile.show', ['locale' => app()->getLocale()]); // ✅ بدون uuid
        }
        $settings = Cache::remember('company_info', 86400, fn () => \App\Models\Settings::first());
        return view('admin.Adminloginpage', compact('settings'));
    }
    public function editAdminProfile(string $uuid)
    {
        $admin = Auth::guard('admin')->user();
    
        // التحقق من أن المستخدم مسجل دخوله
        if (!$admin) {
            return redirect()->route('admin.login', ['locale' => app()->getLocale()]);
        }
    
        // التحقق من أن UUID يخص المستخدم الحالي (لمنع الوصول لملفات الآخرين)
        if ($admin->uuid !== $uuid) {
            abort(403, 'ليس لديك صلاحية لتعديل هذا الملف الشخصي');
        }
    
        // التحقق من الصلاحية (رغم أن middleware يفعلها، لكن للتأكد)
        if (!$admin->hasPermission('edit_admin_profiles')) {
            abort(403, 'ليس لديك صلاحية لتعديل الملف الشخصي');
        }
        $settings = Cache::remember('company_info', 86400, fn () => \App\Models\Settings::first());

        return view('Admin.Profile.editYourProfile', compact('admin', 'settings'));
    }
    
    // في دالة Adminlogin():
public function Adminlogin(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    if (Auth::guard('admin')->attempt($credentials)) {
        $request->session()->regenerate();
        $admin = Auth::guard('admin')->user(); 
        $admin->recordLogin($request->ip());

        // ✅ بدء جلسة عمل عن بُعد تلقائيًا إذا كان وضع العمل "remote"
        if ($admin->work_mode === 'remote') {
            try {
                // ✅ استخدام دالة تمنع التكرار في نفس اليوم
                $session = $admin->startWorkSession('remote', 'تم البدء تلقائيًا عند تسجيل الدخول');
                \Log::info('Remote work session started on login', [
                    'admin_uuid' => $admin->uuid,
                    'session_id' => $session->id,
                    'login_time' => $session->login_time,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to start remote work session on login: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        return redirect()->route('admin.profile.show', ['locale' => app()->getLocale()])
                    ->with('success', 'تم تسجيل الدخول بنجاح');
    }

    return back()->withErrors([
        'email' => 'بيانات الاعتماد غير متطابقة مع سجلاتنا.',
    ])->onlyInput('email');
}
// في ملف: app/Http/Controllers/Admin/SuperAdmin.php

// في ملف: app/Http/Controllers/Admin/SuperAdmin.php

public function logout(Request $request)
{
    $admin = Auth::guard('admin')->user();
    
    if ($admin) {
        try {
            // الحصول على الجلسة النشطة بشكل صريح
            $activeSession = $admin->workSessions()
                ->whereNull('logout_time')
                ->orderBy('login_time', 'desc')
                ->first();
            
            if ($activeSession) {
                Log::info('Ending work session', [
                    'session_id' => $activeSession->id,
                    'login_time' => $activeSession->login_time,
                    'before_logout' => now(),
                ]);
                
                $admin->endWorkSession();
                
                // التحقق النهائي
                $activeSession->refresh();
                Log::info('Session after endWorkSession', [
                    'session_id' => $activeSession->id,
                    'login_time' => $activeSession->login_time,
                    'logout_time' => $activeSession->logout_time,
                    'duration_minutes' => $activeSession->duration_minutes,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to end remote work session on logout: ' . $e->getMessage(), [
                'admin_uuid' => $admin->uuid,
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
    
    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login', ['locale' => app()->getLocale()])
        ->with('success', 'تم تسجيل الخروج بنجاح');
}
    public function showAdminProfile()
    {
         $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login', ['locale' => app()->getLocale()]);
        }

        $counts = Cache::remember("admin_{$admin->id}_stats", 300, fn() => $admin->getAdminStats());
        $rolePermissions = $admin->getRolesAndPermissions();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        // Prefer checking by role slug (more reliable)
        $baseData = array_merge([
            'admin' => $admin,
            'roles' => $rolePermissions['roles'],
            'permissions' => $rolePermissions['permissions'],
            'settings' => $settings,
        ], $counts);

        // ✅ Use hasRole() with slugs (recommended)
        if ($admin->hasRole('HR')) {
            return view('Admin.Adminsprofiles.HRAdminprofile', $baseData);
        } elseif ($admin->hasRole('Sales Manager')) {
            return view('Admin.Adminsprofiles.SalesAdminprofile', $baseData);
        } elseif ($admin->hasRole('sales_agent')) {
            return view('Admin.Adminsprofiles.SalesAgentAdminprofile', $baseData);
        } elseif ($admin->hasRole('Accounting Manager')) {
            return view('Admin.Adminsprofiles.AccountingAdminprofile', $baseData);
        } elseif ($admin->hasRole('customer service Manager')) {
            return view('Admin.Adminsprofiles.CustomerServiceAdminprofile', $baseData);
        }
            return view('Admin.Adminsprofiles.HRAdminprofile', $baseData);
    }
 
    public function initializeDefaultAdmin()
    {
        if (!Admin::where('email', 'MohamedSayed@AES.com')->exists()) {
            $admin = Admin::create([
                'name' => 'Mohamed Sayed',
                'position' => 'CTO',
                'phone' => '01011880064',
                'email' => 'MohamedSayed@AES.com',
                'password' => Hash::make('StrongP@ssw0rd!2025'),
                'gender' => 'male',
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]);

            $superAdminRole = Role::where('slug', 'super_admin')->first();
            if ($superAdminRole) {
                $admin->assignRole($superAdminRole, $admin->id);
            }
            
            Log::info('Default admin account created with super admin role');
            return "تم إنشاء الحساب الافتراضي بنجاح مع صلاحيات المدير العام";
        }
        
        Log::warning('Default admin account already exists');
        return "الحساب الافتراضي موجود بالفعل";
    }


    public function updateAdminProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin || !$admin->hasPermission('edit_admin_profiles')) {
            return redirect()->route('admin.login', ['locale' => app()->getLocale()])->with('error', 'ليس لديك صلاحية لتعديل هذا الملف الشخصي');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:admins,phone,' . $admin->id,
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'gender' => 'required|in:male,female',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ];

        if ($request->filled('current_password') || $request->filled('new_password')) {
            $rules['current_password'] = [
                'required',
                function ($attribute, $value, $fail) use ($admin) {
                    if (!Hash::check($value, $admin->password)) {
                        $fail('كلمة المرور الحالية غير صحيحة');
                    }
                }
            ];

            $rules['new_password'] = [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ];
        }

        $validatedData = $request->validate($rules);

        $updateData = [
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'],
            'gender' => $validatedData['gender'],
        ];

        // معالجة تغيير كلمة المرور
        if ($request->filled('new_password')) {
            $updateData['password'] = $validatedData['new_password'];
        }

        // ✅ معالجة رفع الصورة
        if ($request->hasFile('avatar')) {
            // حذف الصورة القديمة إذا كانت موجودة
            if ($admin->avatar) {
                Storage::disk('public')->delete($admin->avatar);
            }

            // رفع الصورة الجديدة
            $path = $request->file('avatar')->store('avatars', 'public');
            $updateData['avatar'] = $path;
        }

        $admin->update($updateData);

        return redirect()->route('admin.profile.show', ['locale' => app()->getLocale()])->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    public function createEditAdmin()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->hasPermission('view_admins')) {
            abort(403);
        }

        $search = request('search');
        $query = Admin::with('roles');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // ✅ التغيير هنا: استخدم paginate بدل get()
        $AllAdmins = $query->paginate(10);

        $roles = Role::all();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.Profile.edit', compact('admin', 'AllAdmins', 'roles', 'settings'));
    }

    public function createAdmin()
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin || !$admin->hasPermission('view_admins')) {
            abort(403, 'ليس لديك صلاحية لإضافة مشرفين جدد');
        }

        $roles = Role::all();
        return view('Admin.Profile.create', compact('admin', 'roles'));
    }

    public function storeAdmin(Request $request)
    {
        $currentUser = Auth::guard('admin')->user();

        // ✅ تم حذف التحقق من 'manage_admins'
        // الـ middleware في الـ route يتحقق من 'create_admin'

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:admins',
            'gender' => 'required|in:male,female',
            'email' => 'required|email|max:255|unique:admins',
            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
            'avatar' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
            'is_super_admin' => 'nullable|boolean',
        ]);

        // ✅ منع إنشاء Super Admin إلا من Super Admin
        if (!empty($validatedData['is_super_admin']) && !$currentUser->is_super_admin) {
            abort(403, 'فقط المدير العام يمكنه إنشاء مديرين عامين');
        }

        $admin = Admin::create([
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'gender' => $validatedData['gender'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'is_active' => $validatedData['is_active'] ?? false,
            'is_super_admin' => $validatedData['is_super_admin'] ?? false,
            'created_by' => $currentUser->id,
        ]);

        if ($request->hasFile('avatar')) {
            $admin->avatar = $request->file('avatar')->store('avatars', 'public');
            $admin->save();
        }

        if (!empty($validatedData['roles'])) {
            $admin->roles()->sync($validatedData['roles']);
        }

        return redirect()->back()->with('success', 'تم إنشاء المشرف بنجاح');
    }

    public function OtherAdmin($uuid)
    {
        $currentUser = Auth::guard('admin')->user();

        // ✅ تم حذف التحقق من 'manage_admins'
        // الـ middleware في الـ route يتحقق من 'edit_admin'

        $admin = Admin::with('roles')->where('uuid', $uuid)->firstOrFail();
        $roles = Role::all();

        return view('Admin.Profile.update', compact('admin', 'currentUser', 'roles'));
    }
    
    public function updateOtherAdmin(Request $request, $uuid)
    {
        $admin = Admin::where('uuid', $uuid)->firstOrFail();
        $currentUser = Auth::guard('admin')->user();
    
        if ($admin->is_super_admin && !$currentUser->is_super_admin) {
            abort(403, 'لا يمكنك تعديل مدير عام');
        }
    
        if ($request->filled('is_super_admin') && !$currentUser->is_super_admin) {
            abort(403, 'فقط المدير العام يمكنه منح صلاحيات المدير العام');
        }
    
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:admins,phone,' . $admin->id,
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'gender' => 'required|in:male,female',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
            'avatar' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
            'is_super_admin' => 'nullable|boolean',
        ];
    
        if ($request->filled('password')) {
            $rules['password'] = [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ];
        }
    
        $validatedData = $request->validate($rules);
    
        $updateData = [
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'],
            'gender' => $validatedData['gender'],
            'is_active' => $validatedData['is_active'] ?? $admin->is_active,
            'is_super_admin' => $validatedData['is_super_admin'] ?? $admin->is_super_admin,
        ];
    
        // ✅ إصلاح رئيسي: لا تُشفّر يدويًا
        if ($request->filled('password')) {
            $updateData['password'] = $validatedData['password']; // نص عادي
        }
    
        $admin->update($updateData);
    
        // ✅ تحديث الـ remember_token بعد تغيير كلمة المرور (لإبطال الجلسات القديمة)
        if ($request->filled('password')) {
            $admin->setRememberToken(Str::random(60));
            $admin->save(); // حفظ التوكن فقط (لا حاجة لتشفير كلمة المرور هنا)
        }
    
        if ($request->hasFile('avatar')) {
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $admin->avatar = $request->file('avatar')->store('avatars', 'public');
            $admin->save();
        }
    
        if (isset($validatedData['roles'])) {
            $admin->roles()->sync($validatedData['roles']);
        }
    
        // تسجيل الأحداث
        if ($admin->isDirty('password')) {
            Log::info('Admin password changed', [
                'admin_id' => $admin->id,
                'changed_by' => $currentUser->id,
                'ip' => $request->ip()
            ]);
        }
    
        if ($admin->isDirty('is_active')) {
            Log::warning('Admin account status changed', [
                'admin_id' => $admin->id,
                'status' => $admin->is_active,
                'changed_by' => $currentUser->id,
                'ip' => $request->ip()
            ]);
        }

        return redirect()->route('admin.profile.show', ['locale' => app()->getLocale(), 'uuid' => $admin->uuid])
                         ->with('success', 'تم تحديث بيانات المشرف بنجاح');
    }

    public function destroy(string $id)
    {
        $currentUser = Auth::guard('admin')->user();
        
        if ($currentUser->id == $id) {
            return redirect()->back()->with('error', 'لا يمكنك حذف حسابك الخاص');
        }
        
        $admin = Admin::findOrFail($id);
        
        // ✅ تم حذف التحقق من 'manage_admins'
        // الـ middleware في الـ route يتحقق من 'delete_admin'

        // ✅ منع حذف Super Admin إلا من Super Admin (ضروري!)
        if ($admin->is_super_admin && !$currentUser->is_super_admin) {
            return redirect()->back()->with('error', 'لا يمكنك حذف مدير عام');
        }
        
        try {
            DB::beginTransaction();

            $admin->delete();

            DB::commit();
            Log::info('Admin soft deleted successfully', ['id' => $id, 'deleted_by' => $currentUser->id]);

            return redirect()->back()->with('success', 'تم حذف المشرف بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error soft deleting admin: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'خطأ في حذف المشرف');
        }
    }
 
}