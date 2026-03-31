<?php

namespace App\Http\Controllers\Admin\CustomerServices\Assignedcustomerservicesagent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Lead;
use App\Models\Enrollment;
use App\Models\CourseInstance;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssignedCustoomerservicesAgentController extends Controller
{
    /**
     * عرض جميع الكورسات مع الموظفين المعينين عليها
     * الصلاحية المطلوبة: view_course_instances_assigned_agents
     */
    public function index(Request $request)
    {
        // التحقق من الصلاحية عبر Middleware الخاص بك
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $search = $request->get('search', '');
        $agentFilter = $request->get('agent_id', '');

        // جلب الكورسات مع بيانات العلاقة
        $query = CourseInstance::with([
            'course:id,title_ar,title_en',
            'agents:id,uuid,name,email'
        ]);

        // فلترة البحث باسم الكورس
        if ($search) {
            $query->whereHas('course', function($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%");
            });
        }

        // فلترة حسب موظف معين
        if ($agentFilter) {
            $query->whereHas('agents', function($q) use ($agentFilter) {
                $q->where('admins.uuid', $agentFilter);
            });
        }

        $courseInstances = $query->latest()->paginate(15);

        // جلب جميع الموظفين ذوي صلاحية خدمة العملاء لاستخدامهم في الفلتر
        // ملاحظة: نبحث عن أي موظف قد نرغب في تعيينه
        $agents = Admin::whereHas('roles', function($q) {
                $q->where('name', 'Customer Services Agent');
            })
            ->orWhereHas('roles', function($q) {
                $q->where('name', 'super_admin');
            })
            ->get(['uuid', 'name', 'email']);

        return view('Admin.AdminControl.customer-services.AssignedAgents.index', compact('courseInstances', 'agents', 'search', 'agentFilter'));
    }

    /**
     * عرض تفاصيل كورس معين مع الموظفين المعينين عليه
     */
    public function show(CourseInstance $courseInstance)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $courseInstance->load([
            'course:id,title_ar,title_en,image',
            'agents:id,uuid,name,email,phone'
        ]);

        // إحصائيات سريعة
        $studentsCount = $courseInstance->enrollments()->count();
        $activeStudentsCount = $courseInstance->enrollments()->where('enrollment_status', 'active')->count();

        return view('Admin.AdminControl.customer-services.AssignedAgents.show', compact('courseInstance', 'studentsCount', 'activeStudentsCount'));
    }

  /**
 * عرض صفحة تعيين موظف لكورس
 * نفس منطق AssignedLeadsController مع فلترة رول خدمة العملاء
 */
public function create(CourseInstance $courseInstance)
{
    // التحقق من الصلاحية
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
        abort(403, __('Unauthorized access'));
    }

    $courseInstance->load('course:id,title_ar,title_en');

    // ==================== ✅ نفس منطق AssignedLeadsController ====================
    
    // 1. جلب الموظفين المعينين بالفعل على هذا الكورس (للاستبعاد لاحقاً)
    $assignedAgentIds = $courseInstance->agents()->pluck('admins.uuid')->toArray();
    
    // 2. بناء استعلام الموظفين بنفس نمط AssignedLeadsController
    $query = Admin::query()
        ->active() // ✅ استخدام scope active() مثل المثال
        ->whereHas('roles', function($q) {
            // ✅ فلترة حسب رول خدمة العملاء (مثل withRole('Sales-Agent') في المثال)
            $q->where('name', 'Customer Services Agent')
              ->orWhere('name', 'super_admin');
        })
        ->orderBy('name', 'asc'); // ✅ ترتيب أبجدي مثل المثال

    // 3. تطبيق فلترة البحث (نفس منطق search في المثال)
    if (request()->filled('search')) {
        $search = request()->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // 4. استبعاد الموظفين المعينين مسبقاً على هذا الكورس
    if (!empty($assignedAgentIds)) {
        $query->whereNotIn('uuid', $assignedAgentIds);
    }

    // 5. ✅ مكان إضافة فلتر صلاحية myCourseInstance (حسب نظامك المخصص)
    // بما أن نظام الصلاحيات لديك مخصص، اختر أحد الخيارات التالية وعدل الكود:
    
    /* 
    🅰️ الخيار 1: إذا كانت الصلاحيات مخزنة في جدول pivot (admin_permissions)
    $query->whereHas('permissions', function($q) {
        $q->where('permissions.name', 'myCourseInstance'); // عدل أسماء الجداول حسب مشروعك
    });
    
    🅱️ الخيار 2: إذا كانت الصلاحيات مخزنة كـ JSON في جدول admins
    $query->whereJsonContains('permissions', 'myCourseInstance');
    
    🆎 الخيار 3: إذا كان هناك عمود بولياني بسيط
    $query->where('can_view_my_course_instance', true);
    
    🆑 الخيار 4 (الأسهل والأضمن حالياً): الاعتماد على الرول فقط
    // (تم تطبيقه بالفعل في الكود أعلاه عبر whereHas('roles'))
    // عادةً موظفو customer_services_agent يملكون الصلاحيات المطلوبة افتراضياً
    */

    // 6. تنفيذ الاستعلام وجلب البيانات المطلوبة فقط
    $availableAgents = $query->get(['uuid', 'name', 'email', 'phone']);

    // ==================== نهاية المنطق ====================

    return view('Admin.AdminControl.customer-services.AssignedAgents.assign', compact(
        'courseInstance', 
        'availableAgents'
    ));
}

    /**
     * تنفيذ عملية التعيين
     * الصلاحية المطلوبة: create_course_instances_assigned_agents
     */
    public function assign(Request $request, CourseInstance $courseInstance)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'agent_id' => 'required|uuid|exists:admins,uuid',
        ], [
            'agent_id.required' => 'يرجى اختيار موظف',
            'agent_id.uuid' => 'معرف الموظف غير صحيح',
            'agent_id.exists' => 'الموظف غير موجود',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $agentId = $request->agent_id;

        // التحقق من أن الموظف ليس معيناً بالفعل
        $alreadyAssigned = DB::table('course_instance_agents')
            ->where('agent_id', $agentId)
            ->where('course_instance_id', $courseInstance->id)
            ->where('is_active', true)
            ->exists();

        if ($alreadyAssigned) {
            return redirect()->back()
                ->with('error', 'هذا الموظف معين بالفعل على هذا الكورس');
        }

        // تنفيذ التعيين
        DB::table('course_instance_agents')->insert([
            'agent_id' => $agentId,
            'course_instance_id' => $courseInstance->id,
            'assigned_at' => now(),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // مسح الكاش إذا كان مستخدماً
        Cache::forget("course_agents_{$courseInstance->id}");

        // ✅ تم تعديل اسم الروابط لتتوافق مع هيكلية routes الخاصة بك
        return redirect()->route('customer-services.AssignedAgents.show', $courseInstance->id)
            ->with('success', 'تم تعيين الموظف بنجاح على الكورس');
    }

    /**
     * إلغاء تعيين موظف من كورس
     * الصلاحية المطلوبة: delete_course_instances_assigned_agents
     */
    /**
 * إلغاء تعيين موظف من كورس (حذف نهائي من الجدول)
 * الصلاحية المطلوبة: delete_course_instances_assigned_agents
 */
public function unassign(Request $request, CourseInstance $courseInstance, $agentId)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
        abort(403, __('Unauthorized access'));
    }

    // التحقق من وجود التعيين قبل الحذف
    $assignment = DB::table('course_instance_agents')
        ->where('agent_id', $agentId)
        ->where('course_instance_id', $courseInstance->id)
        ->first();

    if (!$assignment) {
        return redirect()->back()
            ->with('error', 'هذا الموظف غير معين على هذا الكورس');
    }

    // ✅ الحذف النهائي من الجدول بدلاً من تحديث is_active
    DB::table('course_instance_agents')
        ->where('agent_id', $agentId)
        ->where('course_instance_id', $courseInstance->id)
        ->delete(); // 🗑️ حذف نهائي (Permanent Delete)

    // مسح الكاش المرتبط
    Cache::forget("course_agents_{$courseInstance->id}");
    Cache::forget("agent_courses_{$agentId}");

    // ✅ رسالة تأكيد توضح أن الحذف نهائي
    return redirect()->back()
        ->with('success', 'تم حذف تعيين الموظف من الكورس نهائياً');
}

    /**
     * عرض جميع الموظفين مع الكورسات المعينين عليها
     */
    public function agentsList(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $search = $request->get('search', '');

        $query = Admin::with(['assignedCourseInstances.course:id,title_ar,title_en'])
            ->whereHas('roles', function($q) {
                $q->where('name', 'Customer Services Agent');
            })
            ->orWhereHas('roles', function($q) {
                $q->where('name', 'super_admin');
            });

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $agents = $query->latest()->paginate(15);

        return view('Admin.AdminControl.customer-services.AssignedAgents.agents-list', compact('agents', 'search'));
    }

    /**
     * تعيين موظف لعدة كورسات دفعة واحدة (Bulk Assign)
     */
    public function bulkAssign(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'agent_id' => 'required|uuid|exists:admins,uuid',
            'course_instances' => 'required|array',
            'course_instances.*' => 'exists:course_instances,id',
        ], [
            'agent_id.required' => 'يرجى اختيار موظف',
            'course_instances.required' => 'يرجى اختيار كورس واحد على الأقل',
            'course_instances.array' => 'صيغة الكورسات غير صحيحة',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $agentId = $request->agent_id;
        $courseInstanceIds = $request->course_instances;
        $successCount = 0;
        $skipCount = 0;

        DB::beginTransaction();
        try {
            foreach ($courseInstanceIds as $courseInstanceId) {
                // التحقق من عدم وجود تعيين مسبق
                $exists = DB::table('course_instance_agents')
                    ->where('agent_id', $agentId)
                    ->where('course_instance_id', $courseInstanceId)
                    ->where('is_active', true)
                    ->exists();

                if ($exists) {
                    $skipCount++;
                    continue;
                }

                DB::table('course_instance_agents')->insert([
                    'agent_id' => $agentId,
                    'course_instance_id' => $courseInstanceId,
                    'assigned_at' => now(),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $successCount++;
                Cache::forget("course_agents_{$courseInstanceId}");
            }

            DB::commit();

            $message = "تم تعيين الموظف على {$successCount} كورس";
            if ($skipCount > 0) {
                $message .= " (تم تخطي {$skipCount} كورس لأن الموظف كان معيناً عليها بالفعل)";
            }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء التعيين: ' . $e->getMessage());
        }
    }

    /**
     * إعادة تفعيل تعيين موظف لكورس (إذا كان ملغى سابقاً)
     */
    public function reactivate(Request $request, CourseInstance $courseInstance, $agentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        DB::table('course_instance_agents')
            ->where('agent_id', $agentId)
            ->where('course_instance_id', $courseInstance->id)
            ->update([
                'is_active' => true,
                'assigned_at' => now(),
                'updated_at' => now(),
            ]);

        Cache::forget("course_agents_{$courseInstance->id}");
        Cache::forget("agent_courses_{$agentId}");

        return redirect()->back()
            ->with('success', 'تم إعادة تفعيل تعيين الموظف بنجاح');
    }
}