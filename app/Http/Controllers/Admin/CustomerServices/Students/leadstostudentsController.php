<?php

namespace App\Http\Controllers\Admin\CustomerServices\Students;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Lead;
use App\Models\Enrollment;
use App\Models\CourseInstance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class leadstostudentsController extends Controller
{
    /**
     * عرض قائمة الطلاب المحولين من Leads
     */
    public function index(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_students')) {
            abort(403, __('Unauthorized access'));
        }

        $query = Student::query()
            ->where('is_active', 1)
            ->with([
                'lead:id,full_name,phone,email,source,status',
                'enrollments' => function($q) {
                    $q->select('id', 'student_id', 'course_instance_id', 'payment_status', 'enrollment_status', 'paid_amount')
                      ->with(
                          'courseInstance:id,course_id,price,discounted_price,start_date,end_date',
                          'courseInstance.course:id,title_ar,title_en,image'
                      );
                },
            ])
            ->latest('created_at');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('payment_status')) {
            $query->whereHas('enrollments', function($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        if ($request->filled('enrollment_status')) {
            $query->whereHas('enrollments', function($q) use ($request) {
                $q->where('enrollment_status', $request->enrollment_status);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $students = $query->paginate($request->per_page ?? 15)->withQueryString();

        $stats = Cache::remember('customer_service_students_stats_'.Auth::guard('admin')->id(), 3600, function() {
            return [
                'total' => Student::where('is_active', 1)->count(),
                'paid' => Student::where('is_active', 1)
                    ->whereHas('enrollments', fn($q) => $q->where('payment_status', 'paid'))->count(),
                'partial' => Student::where('is_active', 1)
                    ->whereHas('enrollments', fn($q) => $q->where('payment_status', 'partial'))->count(),
                'unpaid' => Student::where('is_active', 1)
                    ->whereHas('enrollments', fn($q) => $q->where('payment_status', 'unpaid'))->count(),
            ];
        });

        return view('Admin.AdminControl.customer-services.Students.index', compact('students', 'stats', 'request'));
    }

    /**
     * عرض تفاصيل طالب معين
     */
   /**
 * عرض تفاصيل طالب معين
 */
public function show(Student $student)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_students')) {
        abort(403, __('Unauthorized access'));
    }

    $student->load([
        'lead:id,full_name,phone,email,source,notes,university,faculty,academic_year,major',
        'enrollments' => function($q) {
            $q->with([
                'courseInstance:id,course_id,price,discounted_price,start_date,end_date',
                'courseInstance.course:id,title_ar,title_en,image',
                // ✅ التعديل: تحميل installments داخل financialPlan
                'financialPlan' => function($fp) {
                    $fp->with([
                        'paymentPolicy:id,name_ar,name_en,policy_type,scholarship_percent',
                        'installments' => function($inst) {
                            $inst->orderBy('due_date', 'asc');
                        }
                    ]);
                }
            ]);
        },
    ]);

    $callRecords = null;
    if ($student->lead) {
        $callRecords = $student->lead->callRecords()
            ->with('agent:id,name')
            ->latest('ended_at')
            ->take(10)
            ->get();
    }

    return view('Admin.AdminControl.customer-services.Students.show', compact('student', 'callRecords'));
}

    /**
     * تصدير قائمة الطلاب إلى Excel
     */
    public function export(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('export_students')) {
            abort(403, __('Unauthorized access'));
        }

        $query = Student::query()
            ->where('is_active', 1)
            ->with([
                'lead',
                'enrollments' => function($q) {
                    $q->with(
                        'courseInstance:id,course_id,price,discounted_price,start_date,end_date',
                        'courseInstance.course:id,title_ar,title_en'
                    );
                }
            ]);

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('payment_status')) {
            $query->whereHas('enrollments', function($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        return back()->with('warning', __('Export feature is under development.'));
    }

    /**
     * تحديث حالة الطالب
     */
    public function updateStatus(Request $request, Student $student)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_students')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $student->update([
                'is_active' => $request->is_active,
                'updated_by' => Auth::guard('admin')->id() ?? null,
            ]);

            if (!$request->is_active && $student->enrollments) {
                $student->enrollments->each(function($enrollment) {
                    if ($enrollment->enrollment_status === 'active') {
                        $enrollment->update(['enrollment_status' => 'suspended']);
                    }
                });
            }

            DB::commit();
            Cache::forget('customer_service_students_stats_'.Auth::guard('admin')->id());

            return back()->with('success', __('Student status updated successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to update student status', [
                'student_id' => $student->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', __('Failed to update status: :error', ['error' => $e->getMessage()]));
        }
    }

    /**
     * إعادة تعيين كاش الإحصائيات
     */
    public function refreshStats()
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        Cache::forget('customer_service_students_stats_'.Auth::guard('admin')->id());
        
        return back()->with('success', __('Statistics cache refreshed successfully.'));
    }
    
}