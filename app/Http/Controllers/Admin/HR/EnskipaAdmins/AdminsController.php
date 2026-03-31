<?php

namespace App\Http\Controllers\Admin\HR\EnskipaAdmins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminsController extends Controller
{
    /**
     * Display a listing of admins with roles containing 'Manager'.
     */
    public function index()
    {
        $user = Auth::guard('admin')->user();
        
        // الحصول على جميع الأدوار التي تحتوي على "Manager" في الاسم
        $managerRoles = Role::where('name', 'like', '%Manager%')->pluck('id');
        
        if ($user->is_super_admin) {
            // السوبر أدمن يرى الجميع + السوبر أدمن نفسه
            $admins = Admin::with('roles')
                ->where(function ($query) use ($managerRoles) {
                    $query->whereHas('roles', fn($q) => $q->whereIn('roles.id', $managerRoles))
                          ->orWhere('is_super_admin', true);
                })
                ->paginate(10);
        } else {
            // المديرون العاديون يرون فقط من لديهم أدوار Manager
            $admins = Admin::with('roles')
                ->whereHas('roles', fn($q) => $q->whereIn('roles.id', $managerRoles))
                ->paginate(10);
        }

        return view('Admin.AdminControl.HR.EnskipaAdmins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin.
     */
    public function create()
    {
        $user = Auth::guard('admin')->user();

        if (!$user->hasPermission('create_admin')) {
            abort(403, __('HR.YouDoNotHavePermissionToCreateAdmins'));
        }
        
        // عرض جميع الأدوار التي تحتوي على "Manager"
        $roles = Role::where('name', 'like', '%Manager%')->get();

        return view('Admin.AdminControl.HR.EnskipaAdmins.create', compact('roles'));
    }

    /**
     * Store a newly created admin in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::guard('admin')->user();

        if (!$user->hasPermission('create_admin')) {
            abort(403, __('HR.YouDoNotHavePermissionToCreateAdmins'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:admins,email'],
            'emailnotifi' => ['required', 'email'], // ← إضافة هذا الحقل
            'phone' => ['required', 'string', 'unique:admins,phone'],
            'gender' => ['required', 'in:male,female'],
            'position' => ['required', 'in:admin,staff'], // ← تغيير هنا
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,id'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // ✅ الإصلاح الأساسي: استخدام UUID بدل ID
        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'emailnotifi' => $validated['emailnotifi'], // ← إضافة هذا الحقل
            'phone' => $validated['phone'],
            'gender' => $validated['gender'],
            'position' => $validated['position'], // ← استخدام القيمة مباشرة
            'password' => $validated['password'],
            'is_active' => $request->filled('is_active'),
            'created_by' => $user->uuid, // ← ✅ الصحيح الآن
        ]);

        if ($request->hasFile('avatar')) {
            $admin->avatar = $request->file('avatar')->store('avatars', 'public');
            $admin->save();
        }

        // ربط الأدوار باستخدام IDs مباشرة
        $admin->roles()->sync($validated['roles']);

        return redirect()
            ->route('HR.manager.Admins.index', ['locale' => app()->getLocale()])
            ->with('success', __('HR.AdminCreatedSuccessfully', ['name' => $admin->name]));
    }

    /**
     * Show the form for editing the specified admin.
     */
    public function edit(string $uuid)
    {
        $user = Auth::guard('admin')->user();
        $admin = Admin::with('roles')->where('uuid', $uuid)->firstOrFail();

        if (!$user->hasPermission('edit_admin')) {
            abort(403, __('HR.YouDoNotHavePermissionToEditAdmins'));
        }

        // لا يمكن لغير السوبر أدمن تعديل سوبر أدمن
        if ($admin->is_super_admin && !$user->is_super_admin) {
            abort(403, 'لا يمكنك تعديل مدير عام');
        }

        // عرض جميع الأدوار التي تحتوي على "Manager"
        $roles = Role::where('name', 'like', '%Manager%')->get();

        return view('Admin.AdminControl.HR.EnskipaAdmins.edit', compact('admin', 'roles'));
    }

    /**
     * Update the specified admin in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $user = Auth::guard('admin')->user();
        $admin = Admin::where('uuid', $uuid)->firstOrFail();

        if (!$user->hasPermission('edit_admin')) {
            abort(403, __('HR.YouDoNotHavePermissionToEditAdmins'));
        }

        if ($admin->is_super_admin && !$user->is_super_admin) {
            abort(403, 'لا يمكنك تعديل مدير عام');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:admins,email,' . $admin->id],
            'emailnotifi' => ['required', 'email'],
            'phone' => ['required', 'string', 'unique:admins,phone,' . $admin->id],
            'gender' => ['required', 'in:male,female'],
            'position' => ['required', 'in:admin,staff'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,id'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = [
                'required',
                'confirmed',
                Password::min(12)->mixedCase()->numbers()->symbols()->uncompromised(),
            ];
        }

        $validated = $request->validate($rules);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'emailnotifi' => $validated['emailnotifi'],
            'phone' => $validated['phone'],
            'gender' => $validated['gender'],
            'position' => $validated['position'],
            'is_active' => $request->filled('is_active'),
        ];

        // ✅ الإصلاح: بدون تشفير يدوي
        if ($request->filled('password')) {
            $updateData['password'] = $validated['password']; // ← التغيير الوحيد المطلوب
            $admin->setRememberToken(Str::random(60));
        }

        $admin->update($updateData);

        if ($request->hasFile('avatar')) {
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $admin->avatar = $request->file('avatar')->store('avatars', 'public');
            $admin->save();
        }

        $admin->roles()->sync($validated['roles']);

        Log::info('Admin updated by HR', [
            'admin_id' => $admin->uuid,
            'updated_by' => $user->uuid,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('HR.manager.Admins.index', ['locale' => app()->getLocale()])
            ->with('success', __('HR.AdminUpdatedSuccessfully', ['name' => $admin->name]));
    }
    
    /**
     * Display the specified admin.
     */
    public function show(string $uuid)
    {
        $user = Auth::guard('admin')->user();
        $admin = Admin::with(['roles', 'creator'])->where('uuid', $uuid)->firstOrFail();

        return view('Admin.AdminControl.HR.EnskipaAdmins.show', compact('admin'));
    }

    /**
     * Soft delete the specified admin.
     */
    public function destroy(string $uuid)
    {
        $user = Auth::guard('admin')->user();
        $admin = Admin::where('uuid', $uuid)->firstOrFail();

        if (!$user->hasPermission('delete_admin')) {
            abort(403, __('HR.YouDoNotHavePermissionToDeleteAdmins'));
        }

        if ($admin->is_super_admin && !$user->is_super_admin) {
            return back()->with('error', __('HR.CannotDeleteSuperAdmin'));
        }

        if ($admin->id === $user->id) {
            return back()->with('error', __('HR.CannotDeleteYourOwnAccount'));
        }

        $admin->delete();

        Log::info('Admin soft-deleted by HR', [
            'deleted_admin_id' => $admin->uuid, // ← استخدام UUID
            'deleted_by' => $user->uuid, // ← استخدام UUID
        ]);

        return redirect()
            ->route('HR.manager.Admins.index', ['locale' => app()->getLocale()])
            ->with('success', __('HR.AdminDeletedSuccessfully', ['name' => $admin->name]));
    }

    /**
     * Display trashed admins.
     */
    public function trashed()
    {
        $user = Auth::guard('admin')->user();
        
        // استخدام البحث الديناميكي بدلاً من القائمة الثابتة
        $managerRoles = Role::where('name', 'like', '%Manager%')->pluck('id');

        $admins = Admin::onlyTrashed()
            ->whereHas('roles', fn($q) => $q->whereIn('roles.id', $managerRoles))
            ->with('roles')
            ->orderBy('deleted_at', 'desc')
            ->paginate(15);

        return view('Admin.AdminControl.HR.EnskipaAdmins.trashed', compact('admins'));
    }

    /**
     * Restore a soft-deleted admin.
     */
    public function restore(string $uuid)
    {
        $user = Auth::guard('admin')->user(); 
        if (!$user->hasPermission('delete_admin')) {
            abort(403, __('HR.YouDoNotHavePermissionToRestoreAdmins'));
        }

        $admin = Admin::withTrashed()->where('uuid', $uuid)->firstOrFail();
        $admin->restore();

        return redirect()
            ->route('HR.manager.Admins.trashed', ['locale' => app()->getLocale()])
            ->with('success', __('HR.AdminRestoredSuccessfully', ['name' => $admin->name]));
    }
}