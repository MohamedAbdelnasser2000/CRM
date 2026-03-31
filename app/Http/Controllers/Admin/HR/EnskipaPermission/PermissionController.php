<?php
 
namespace App\Http\Controllers\Admin\HR\EnskipaPermission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Permission; // تأكد من وجود النموذج

class PermissionController extends Controller
{
    /**
     * عرض قائمة جميع الصلاحيات
     */
    // في PermissionController.php
public function index()
{
    $admin = $this->authorizeSuperAdmin();
    $user = Auth::guard('admin')->user();

    // تغيير هنا
    if (!$user->hasPermission('view_permissions')) {
        abort(403, __('You do not have permission to access this page'));
    }
    
    $permissions = Permission::latest()->paginate(20);
    return view('Admin.AdminControl.HR.permissions.index', compact('permissions','admin'));
}

    /**
     * عرض نموذج إنشاء صلاحية جديدة
     */
    public function create()
    {
        $admin = $this->authorizeSuperAdmin();
        return view('Admin.AdminControl.HR.permissions.create',compact('admin'));
    }

    /**
     * حفظ صلاحية جديدة
     */
    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:permissions,slug',
            'description' => 'nullable|string',
            'module' => 'nullable|string|max:100',
        ], [
            'slug.unique' => 'معرف الصلاحية (Slug) مستخدم بالفعل.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Permission::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'module' => $request->module,
        ]);

        return redirect()->route('HR.manager.permissions.index')->with('success', 'تم إنشاء الصلاحية بنجاح.');
    }

    /**
     * عرض تفاصيل صلاحية
     */
    public function show(Permission $permission)
    {
        $this->authorizeSuperAdmin();
        return view('Admin.AdminControl.HR.permissions.show', compact('permission'));
    }

    /**
     * عرض نموذج تعديل صلاحية
     */
    public function edit(Permission $permission)
    {
        $this->authorizeSuperAdmin();
        return view('Admin.AdminControl.HR.permissions.edit', compact('permission'));
    }

    /**
     * تحديث صلاحية
     */
    public function update(Request $request, Permission $permission)
    {
        $this->authorizeSuperAdmin();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:permissions,slug,' . $permission->id,
            'description' => 'nullable|string',
            'module' => 'nullable|string|max:100',
        ], [
            'slug.unique' => 'معرف الصلاحية (Slug) مستخدم بالفعل.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $permission->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'module' => $request->module,
        ]);

        return redirect()->route('HR.manager.permissions.index')->with('success', 'تم تحديث الصلاحية بنجاح.');
    }

    /**
     * حذف صلاحية
     */
    public function destroy(Permission $permission)
    {
        $this->authorizeSuperAdmin();

        // اختياري: منع حذف صلاحيات نظام أساسية (يمكنك تفعيله لاحقًا)
        // if (in_array($permission->slug, ['view_admins', 'access_hr_dashboard', ...])) {
        //     return redirect()->back()->with('error', 'لا يمكن حذف هذه الصلاحية الأساسية.');
        // }

        $permission->delete();
        return redirect()->route('HR.manager.permissions.index')->with('success', 'تم حذف الصلاحية بنجاح.');
    }

    /**
     * التحقق من أن المستخدم هو Super Admin
     */
    // استبدل هذه الدالة
private function authorizeSuperAdmin()
{
    $user = Auth::guard('admin')->user();
    // تحقق من الصلاحية بدل Super Admin
    if (!$user || !$user->hasPermission('view_permissions')) {
        abort(403, 'غير مسموح. يجب أن تمتلك صلاحية عرض الصلاحيات.');
    }
}
}