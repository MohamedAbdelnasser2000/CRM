<?php

namespace App\Http\Controllers\Admin\Accounting\leadsEnrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Lead;
use App\Models\CourseInstance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Notifications\NewEnrollmentNotification;
use App\Models\Admin;
use Illuminate\Support\Facades\Cache;

class EnrollmentController extends Controller
{
    /**
     * عرض جميع التسجيلات
     */
    public function index(Request $request)
    {
        $query = Enrollment::with(['student.lead', 'courseInstance.course'])
            ->orderBy('created_at', 'desc');

        // تصفية حسب حالة الدفع
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // تصفية حسب حالة التسجيل
        if ($request->filled('enrollment_status')) {
            $query->where('enrollment_status', $request->enrollment_status);
        }

        // تصفية حسب الطالب
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // بحث
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('student.lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhere('phone', 'like', "%{$searchTerm}%");
            });
        }

        $enrollments = $query->paginate(15);
        $stats = $this->getEnrollmentStats();

        return view('Admin.AdminControl.Accounting.Student.Enrollments.index', compact('enrollments', 'stats'));
    }

    /**
     * عرض تفاصيل تسجيل معين
     */
    public function show($id)
    {
        $enrollment = Enrollment::with([
            'student.lead',
            'courseInstance.course',
            'financialPlan.installments',
            'financialPlan.policy'
        ])->findOrFail($id);

        return view('Admin.AdminControl.Student.Enrollments.show', compact('enrollment'));
    }

    /**
     * إنشاء تسجيل جديد (من الليد)
     */
    public function createFromLead($leadId)
    {
        $lead = Lead::with(['student', 'preferredInstance.course'])->findOrFail($leadId);

        // التحقق من عدم وجود تسجيل مسبق
        if ($lead->student && $lead->student->enrollments()->count() > 0) {
            return back()->with('error', __('This lead already has an enrollment.'));
        }

        // إذا لم يكن هناك طالب، قم بإنشاء واحد
        if (!$lead->student) {
            $student = $lead->convertToStudent();
        } else {
            $student = $lead->student;
        }

        return view('Admin.AdminControl.Student.Enrollments.create-from-lead', compact('lead', 'student'));
    }

    /**
     * حفظ التسجيل الجديد
     */
    public function storeFromLead(Request $request, $leadId)
    {
        DB::beginTransaction();
        
        try {
            $lead = Lead::with('student')->findOrFail($leadId);

            // التحقق من وجود طالب
            $student = $lead->student;
            if (!$student) {
                throw new \Exception(__('Student not found. Please convert lead to student first.'));
            }

            // التحقق من وجود كورس
            if (!$lead->preferred_instance_id) {
                throw new \Exception(__('No course instance selected for this lead.'));
            }

            $courseInstance = CourseInstance::findOrFail($lead->preferred_instance_id);

            // التحقق من التسجيل المسبق
            $existing = Enrollment::where('student_id', $student->id)
                ->where('course_instance_id', $courseInstance->id)
                ->first();

            if ($existing) {
                throw new \Exception(__('This student is already enrolled in this course.'));
            }

            // التحقق من صحة المبلغ
            $paidAmount = $request->input('paid_amount', 0);
            $coursePrice = $courseInstance->final_price;
            
            if ($paidAmount > $coursePrice) {
                throw new \Exception(__('Paid amount cannot exceed course price.'));
            }

            // تحديد حالة الدفع
            $paymentStatus = $request->input('payment_status', 'pending');
            if ($paidAmount >= $coursePrice && $coursePrice > 0) {
                $paymentStatus = 'paid';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'partial';
            }

            // تحديد حالة التسجيل
            $enrollmentStatus = ($paymentStatus === 'paid' || $paymentStatus === 'partial') 
                ? 'active' 
                : 'pending';

            // إنشاء التسجيل
            $enrollment = Enrollment::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'student_id' => $student->id,
                'course_instance_id' => $courseInstance->id,
                'paid_amount' => $paidAmount,
                'payment_status' => $paymentStatus,
                'enrollment_status' => $enrollmentStatus,
            ]);

            // تحديث حالة الليد
            $lead->update([
                'status' => 'converted',
                'is_active' => false
            ]);

            DB::commit();

            Log::info('Enrollment created successfully', [
                'enrollment_id' => $enrollment->id,
                'student_id' => $student->id,
                'lead_id' => $leadId,
                'paid_amount' => $paidAmount
            ]);

            return redirect()->route('admin.students.enrollments.index')
                ->with('success', __('Enrollment created successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating enrollment', [
                'lead_id' => $leadId,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * تحديث حالة الدفع
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid,waived',
        ]);

        DB::beginTransaction();
        
        try {
            $enrollment = Enrollment::findOrFail($id);
            $coursePrice = $enrollment->courseInstance->final_price;
            $newPaidAmount = $request->paid_amount;

            // التحقق من صحة المبلغ
            if ($newPaidAmount > $coursePrice) {
                throw new \Exception(__('Paid amount cannot exceed course price.'));
            }

            // تحديث حالة الدفع
            $enrollment->update([
                'paid_amount' => $newPaidAmount,
                'payment_status' => $request->payment_status,
            ]);

            // تحديث حالة التسجيل تلقائياً
            if ($request->payment_status === 'paid' || $request->payment_status === 'partial') {
                $enrollment->update(['enrollment_status' => 'active']);
            }

            DB::commit();

            Log::info('Enrollment payment updated', [
                'enrollment_id' => $id,
                'old_amount' => $enrollment->getOriginal('paid_amount'),
                'new_amount' => $newPaidAmount,
                'payment_status' => $request->payment_status
            ]);

            return back()->with('success', __('Payment status updated successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * تحديث حالة التسجيل
     */
    public function updateEnrollmentStatus(Request $request, $id)
    {
        $request->validate([
            'enrollment_status' => 'required|in:active,dropped,completed,failed',
        ]);

        $enrollment = Enrollment::findOrFail($id);
        $enrollment->update(['enrollment_status' => $request->enrollment_status]);

        Log::info('Enrollment status updated', [
            'enrollment_id' => $id,
            'status' => $request->enrollment_status
        ]);

        return back()->with('success', __('Enrollment status updated successfully!'));
    }

    /**
     * حذف التسجيل
     */
    public function destroy($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        
        // التحقق من عدم وجود خطة مالية مرتبطة
        if ($enrollment->financialPlan) {
            return back()->with('error', __('Cannot delete enrollment with active financial plan.'));
        }

        $enrollment->delete();

        Log::info('Enrollment deleted', ['enrollment_id' => $id]);

        return redirect()->route('admin.students.enrollments.index')
            ->with('success', __('Enrollment deleted successfully!'));
    }

    /**
     * الحصول على إحصائيات التسجيلات
     */
    private function getEnrollmentStats()
    {
        return [
            'total' => Enrollment::count(),
            'active' => Enrollment::where('enrollment_status', 'active')->count(),
            'completed' => Enrollment::where('enrollment_status', 'completed')->count(),
            'dropped' => Enrollment::where('enrollment_status', 'dropped')->count(),
            'paid' => Enrollment::where('payment_status', 'paid')->count(),
            'partial' => Enrollment::where('payment_status', 'partial')->count(),
            'pending' => Enrollment::where('payment_status', 'pending')->count(),
            'total_revenue' => Enrollment::sum('paid_amount'),
        ];
    }

    /**
     * عرض التسجيلات الخاصة بطالب معين
     */
    public function studentEnrollments($studentId)
    {
        $student = Student::with('lead')->findOrFail($studentId);
        $enrollments = Enrollment::with(['courseInstance.course', 'financialPlan'])
            ->where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.AdminControl.Student.Enrollments.student-enrollments', compact('student', 'enrollments'));
    }

    /**
     * تقرير الإيرادات
     */
    public function revenueReport(Request $request)
    {
        $query = Enrollment::query();

        // تصفية حسب الفترة الزمنية
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // تصفية حسب حالة الدفع
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $enrollments = $query->get();
        
        $report = [
            'total_enrollments' => $enrollments->count(),
            'total_revenue' => $enrollments->sum('paid_amount'),
            'average_payment' => $enrollments->avg('paid_amount'),
            'by_payment_status' => $enrollments->groupBy('payment_status')->map->count(),
            'by_course' => $enrollments->groupBy('course_instance_id')->map(function($items) {
                return [
                    'count' => $items->count(),
                    'revenue' => $items->sum('paid_amount'),
                    'course' => $items->first()->courseInstance->course->title_en ?? 'Unknown'
                ];
            }),
        ];

        return view('Admin.AdminControl.Student.Enrollments.revenue-report', compact('report', 'enrollments'));
    }
    
}