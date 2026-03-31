<?php

namespace App\Http\Controllers\Admin\CustomerServices\StudentFinancialProfile;

use App\Http\Controllers\Controller;
use App\Models\Settings; // ← اسم الموديل بالحروف الكبيرة (PSR-4)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\TransferredFund;
use App\Models\PaymentInstallment; 
use Carbon\Carbon;

class StudentFinancialProfileController extends Controller
{ 
    /**
 * ✅ عرض جميع الطلاب مع إمكانية البحث
 */
public function studentsIndex(Request $request)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ جلب الطلاب مع البيانات المرتبطة
    $query = Student::with([
        'lead:id,full_name,phone,email,university,faculty,academic_year',
        'enrollments' => function($q) {
            $q->with([
                'courseInstance.course:id,title_ar,title_en',
                'financialPlan.installments'
            ]);
        }
    ])
    ->orderBy('created_at', 'desc');

    // 🔍 بحث باسم الطالب أو الهاتف أو البريد
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->whereHas('lead', function($q) use ($searchTerm) {
            $q->where('full_name', 'LIKE', "%{$searchTerm}%")
              ->orWhere('phone', 'LIKE', "%{$searchTerm}%")
              ->orWhere('email', 'LIKE', "%{$searchTerm}%");
        });
    }

    // 🔍 فلترة حسب الجامعة
    if ($request->filled('university')) {
        $query->whereHas('lead', function($q) use ($request) {
            $q->where('university', 'LIKE', "%{$request->university}%");
        });
    }

    // 🔍 فلترة حسب الكلية
    if ($request->filled('faculty')) {
        $query->whereHas('lead', function($q) use ($request) {
            $q->where('faculty', 'LIKE', "%{$request->faculty}%");
        });
    }

    // 🔍 عرض الطلاب النشطين فقط
    if ($request->boolean('active_only')) {
        $query->where('is_active', true);
    }

    $students = $query->paginate($request->per_page ?? 15)->withQueryString();

    // ✅ معالجة البيانات وحساب الإحصائيات لكل طالب
    $studentsData = $students->map(function($student) {
        $totalPaid = 0;
        $totalPending = 0;
        $totalExpected = 0;
        $totalEnrollments = $student->enrollments->count();
        $activeEnrollments = 0;
        $completedEnrollments = 0;

        foreach ($student->enrollments as $enrollment) {
            if ($enrollment->financialPlan) {
                $totalExpected += $enrollment->financialPlan->total_amount_after_discount ?? 0;
                $totalPaid += $enrollment->paid_amount ?? 0;
                
                $installments = $enrollment->financialPlan->installments;
                $pendingAmount = $installments->where('status', 'pending')->sum('amount');
                $totalPending += $pendingAmount;
            }

            if ($enrollment->enrollment_status === 'active') {
                $activeEnrollments++;
            }
            if ($enrollment->enrollment_status === 'completed') {
                $completedEnrollments++;
            }
        }

        $completionRate = $totalExpected > 0 
            ? round(($totalPaid / $totalExpected) * 100, 2) 
            : 0;

        return [
            'student' => $student,
            'lead' => $student->lead,
            'total_enrollments' => $totalEnrollments,
            'active_enrollments' => $activeEnrollments,
            'completed_enrollments' => $completedEnrollments,
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'total_expected' => $totalExpected,
            'completion_rate' => $completionRate,
        ];
    });

    // 📊 الإحصائيات العامة
    $stats = [
        'total_students' => $studentsData->count(),
        'active_students' => $studentsData->filter(fn($s) => $s['student']->is_active)->count(),
        'total_paid' => $studentsData->sum('total_paid'),
        'total_pending' => $studentsData->sum('total_pending'),
    ];

    return view('Admin.AdminControl.customer-services.StudentFinancialProfile.students-index', 
        compact('studentsData', 'students', 'stats'));
}

/**
 * ✅ عرض الملف المالي للطالب
 */
public function studentFinancialProfile($studentId)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    $student = Student::with([
        'lead:id,full_name,phone,email,university,faculty,academic_year,major',
        'enrollments' => function($q) {
            $q->with([
                'courseInstance' => function($q2) {
                    $q2->with([
                        'course:id,title_ar,title_en,image,start_date,end_date',
                        'instructor:id,first_name,last_name'
                    ]);
                },
                'financialPlan' => function($q2) {
                    $q2->with([
                        'policy:id,name_ar,name_en,policy_type',
                        'installments'
                    ]);
                }
            ]);
        }
    ])->findOrFail($studentId);

    // ✅ جلب جميع التحويلات المالية للطالب
    $transfers = TransferredFund::where('payer_id', $student->id)
        ->where('payer_type', Student::class)
        ->with(['toWallet:id,name_ar,currency', 'paymentInstallment:id,amount,status'])
        ->orderBy('transferred_at', 'desc')
        ->get();

    // ✅ حساب الإحصائيات الشاملة
    $stats = $this->calculateFinancialStats($student->id, $transfers);

    // ✅ حساب الإحصائيات لكل تسجيل
    $enrollmentStats = $student->enrollments->map(function($enrollment) {
        $totalAmount = $enrollment->financialPlan?->total_amount_after_discount ?? 0;
        $paidAmount = $enrollment->paid_amount ?? 0;
        $remainingAmount = $totalAmount - $paidAmount;
        
        $installmentsCount = $enrollment->financialPlan?->installments?->count() ?? 0;
        $paidInstallmentsCount = $enrollment->financialPlan?->installments?->where('status', 'paid')->count() ?? 0;
        $pendingInstallmentsCount = $installmentsCount - $paidInstallmentsCount;
        
        $overdueInstallmentsCount = $enrollment->financialPlan?->installments?->filter(function($inst) {
            return $inst->status === 'pending' && Carbon::parse($inst->due_date)->isPast();
        })->count() ?? 0;

        $completionRate = $totalAmount > 0 
            ? round(($paidAmount / $totalAmount) * 100, 2) 
            : 0;

        return [
            'enrollment' => $enrollment,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'installments_count' => $installmentsCount,
            'paid_installments_count' => $paidInstallmentsCount,
            'pending_installments_count' => $pendingInstallmentsCount,
            'overdue_installments_count' => $overdueInstallmentsCount,
            'completion_rate' => $completionRate,
        ];
    });

    return view('Admin.AdminControl.customer-services.StudentFinancialProfile.show', 
        compact('student', 'transfers', 'stats', 'enrollmentStats'));
}
/**
 * ✅ عرض سجل مدفوعات مفصل للطالب
 */
public function paymentHistory($studentId, Request $request)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    $student = Student::with([
        'lead:id,full_name,phone,email,university,faculty,academic_year',
        'enrollments' => function($q) {
            $q->with([
                'courseInstance.course:id,title_ar,title_en',
                'financialPlan.installments'
            ]);
        }
    ])->findOrFail($studentId);

    $query = TransferredFund::where('payer_id', $student->id)
        ->where('payer_type', Student::class)
        ->with(['toWallet:id,name_ar,name_en,type,current_balance', 'paymentInstallment:id,installment_number,amount,status']);

    // 🔍 فلترة حسب التاريخ
    if ($request->filled('date_from')) {
        $query->whereDate('transferred_at', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->whereDate('transferred_at', '<=', $request->date_to);
    }

    // 🔍 فلترة حسب الحالة
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // 🔍 فلترة حسب طريقة الدفع
    if ($request->filled('payment_method')) {
        $query->where('payment_method', $request->payment_method);
    }

    $payments = $query->orderBy('transferred_at', 'desc')
        ->paginate($request->per_page ?? 15)
        ->withQueryString();

    $totalPaid = $payments->sum('amount');
    $totalPaymentsCount = $payments->total();
    
    $pendingInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
        $q->where('student_id', $studentId);
    })
    ->where('status', 'pending')
    ->count();

    $paidInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
        $q->where('student_id', $studentId);
    })
    ->where('status', 'paid')
    ->count();

    $overdueInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
        $q->where('student_id', $studentId);
    })
    ->where('status', 'pending')
    ->where('due_date', '<', now()->toDateString())
    ->count();

    return view('Admin.AdminControl.customer-services.StudentFinancialProfile.payment-history', 
        compact('student', 'payments', 'totalPaid', 'totalPaymentsCount', 
            'pendingInstallments', 'paidInstallments', 'overdueInstallments'));
}
/**
 * ✅ حساب الإحصائيات المالية الشاملة
 */
private function calculateFinancialStats($studentId, $transfers)
{
    $totalPaid = $transfers->sum('amount');
    
    $installments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
        $q->where('student_id', $studentId);
    })->get();

    $totalExpected = $installments->sum('amount');
    $totalPending = $totalExpected - $transfers->sum('amount');
    
    $paidInstallmentsCount = $installments->where('status', 'paid')->count();
    $pendingInstallmentsCount = $installments->where('status', 'pending')->count();
    $overdueInstallmentsCount = $installments->filter(function($inst) {
        return $inst->status === 'pending' && Carbon::parse($inst->due_date)->isPast();
    })->count();

    $totalEnrollments = Enrollment::where('student_id', $studentId)->count();
    $activeEnrollments = Enrollment::where('student_id', $studentId)
        ->where('enrollment_status', 'active')->count();

    return [
        'total_paid' => $totalPaid,
        'total_expected' => $totalExpected,
        'total_pending' => max(0, $totalPending),
        'paid_installments_count' => $paidInstallmentsCount,
        'pending_installments_count' => $pendingInstallmentsCount,
        'overdue_installments_count' => $overdueInstallmentsCount,
        'total_enrollments' => $totalEnrollments,
        'active_enrollments' => $activeEnrollments,
        'total_transfers' => $transfers->count(),
        'completion_rate' => $totalExpected > 0 
            ? round(($totalPaid / $totalExpected) * 100, 2) 
            : 0,
    ];
}
    /**
     * ✅ عرض الملف المالي للطالب
     */
    /**
 * ✅ عرض الملف المالي للطالب
 */
public function show($studentId)
{
    // 🔐 التحقق من الصلاحية
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ جلب الطالب مع جميع البيانات المرتبطة
    // ✅ ✅ ✅ تم تصحيح select للـ course (إزالة start_date, end_date)
    $student = Student::with([
        'lead:id,full_name,phone,email,university,faculty,academic_year,major',
        'enrollments' => function($q) {
            $q->with([
                'courseInstance' => function($q2) {
                    $q2->with([
                        // ✅ ✅ ✅ تصحيح: إزالة start_date, end_date من course
                        'course:id,title_ar,title_en,image',
                        'instructor:id,first_name,last_name,phone,email'
                    ]);
                },
                'financialPlan' => function($q2) {
                    $q2->with([
                        'policy:id,name_ar,name_en,policy_type,scholarship_percent,initial_payment_percent',
                        'installments'
                    ]);
                }
            ]);
        }
    ])->findOrFail($studentId);

    // ✅ جلب جميع التحويلات المالية للطالب
    $transfers = TransferredFund::where('payer_id', $student->id)
        ->where('payer_type', Student::class)
        ->with(['toWallet:id,name_ar,currency', 'paymentInstallment:id,amount,status'])
        ->orderBy('transferred_at', 'desc')
        ->get();

    // ✅ جلب جميع الأقساط للطالب
    $installments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
        $q->where('student_id', $studentId);
    })
    ->with([
        'financialPlan.enrollment.courseInstance.course:id,title_ar,title_en',
        'financialPlan.policy:id,name_ar,policy_type'
    ])
    ->orderBy('due_date', 'desc')
    ->get();

    // ✅ حساب الإحصائيات الشاملة
    $stats = $this->calculateFinancialStats($studentId, $transfers, $installments);

    // ✅ حساب الإحصائيات لكل تسجيل
    $enrollmentStats = $student->enrollments->map(function($enrollment) {
        $totalAmount = $enrollment->financialPlan?->total_amount_after_discount ?? 0;
        $paidAmount = $enrollment->paid_amount ?? 0;
        $remainingAmount = $totalAmount - $paidAmount;
        
        $installmentsCount = $enrollment->financialPlan?->installments?->count() ?? 0;
        $paidInstallmentsCount = $enrollment->financialPlan?->installments?->where('status', 'paid')->count() ?? 0;
        $pendingInstallmentsCount = $installmentsCount - $paidInstallmentsCount;
        
        $overdueInstallmentsCount = $enrollment->financialPlan?->installments?->filter(function($inst) {
            return $inst->status === 'pending' && Carbon::parse($inst->due_date)->isPast();
        })->count() ?? 0;

        // ✅ ✅ ✅ حماية من القسمة على صفر
        $completionRate = $totalAmount > 0 
            ? round(($paidAmount / $totalAmount) * 100, 2) 
            : ($paidAmount > 0 ? 100 : 0);

        return [
            'enrollment' => $enrollment,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'installments_count' => $installmentsCount,
            'paid_installments_count' => $paidInstallmentsCount,
            'pending_installments_count' => $pendingInstallmentsCount,
            'overdue_installments_count' => $overdueInstallmentsCount,
            'completion_rate' => $completionRate,
        ];
    });

    return view('Admin.AdminControl.customer-services.StudentFinancialProfile.show', 
        compact('student', 'transfers', 'installments', 'stats', 'enrollmentStats'));
}
/**
 * ✅ عرض تفاصيل تحويل مالي معين
 */
public function showTransfer($studentId, $transferId)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ جلب التحويل المالي مع جميع العلاقات
    $transfer = TransferredFund::with([
        'payer',
        'receiver:id,name,email,position',
        'toWallet:id,name_ar,name_en,type,current_balance',
        'fromWallet:id,name_ar,name_en,type,current_balance',
        'paymentInstallment:id,amount,status,due_date,paid_at',
        'paymentInstallment.financialPlan.enrollment.student.lead',
        'paymentInstallment.financialPlan.enrollment.courseInstance.course',
        'paymentInstallment.financialPlan.policy',
        'treasuryEntry:id,amount,status,entry_type,created_at'
    ])->findOrFail($transferId);

    // ✅ التحقق من أن التحويل تابع للطالب المحدد
    if ($transfer->payer_id !== $studentId) {
        return back()->with('error', __('This transfer does not belong to this student.'));
    }

    // ✅ جلب الطالب
    $student = Student::with([
        'lead:id,full_name,phone,email,university,faculty,academic_year'
    ])->findOrFail($studentId);

    // ✅ عرض الـ View
    return view('Admin.AdminControl.customer-services.StudentFinancialProfile.transfer-show', 
        compact('transfer', 'student'));
}
 
    /**
     * ✅ عرض تفاصيل قسط معين من الملف المالي
     */
    public function installmentDetails($studentId, $installmentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $student = Student::findOrFail($studentId);

        $installment = PaymentInstallment::with([
            'financialPlan.enrollment.student.lead',
            'financialPlan.enrollment.courseInstance.course',
            'financialPlan.policy',
            'transferredFund'
        ])->findOrFail($installmentId);

        // ✅ التحقق من أن القسط تابع للطالب
        if ($installment->financialPlan->enrollment->student_id !== $student->id) {
            abort(403, __('This installment does not belong to this student.'));
        }

        return view('Admin.AdminControl.customer-services.StudentFinancialProfile.installment-details', 
            compact('student', 'installment'));
    }

    /**
     * ✅ تصدير التقرير المالي للطالب (PDF/Excel)
     */
    public function exportReport($studentId, Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $student = Student::with([
            'lead:id,full_name,phone,email,university,faculty,academic_year',
            'enrollments' => function($q) {
                $q->with([
                    'courseInstance.course:id,title_ar,title_en',
                    'financialPlan.policy:id,name_ar,policy_type',
                    'financialPlan.installments'
                ]);
            }
        ])->findOrFail($studentId);

        $transfers = TransferredFund::where('payer_id', $student->id)
            ->where('payer_type', Student::class)
            ->orderBy('transferred_at', 'desc')
            ->get();

        $installments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })
        ->orderBy('due_date', 'desc')
        ->get();

        $stats = $this->calculateFinancialStats($studentId, $transfers, $installments);

        // ✅ تصدير CSV
        if ($request->format === 'csv') {
            return $this->exportToCsv($student, $transfers, $installments, $stats);
        }

        // ✅ تصدير PDF (يمكن إضافة مكتبة مثل DomPDF)
        return view('Admin.AdminControl.customer-services.StudentFinancialProfile.export-pdf', 
            compact('student', 'transfers', 'installments', 'stats'));
    }

    /**
     * ✅ تصدير إلى CSV
     */
    private function exportToCsv($student, $transfers, $installments, $stats)
    {
        $filename = 'student_financial_report_' . $student->id . '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($student, $transfers, $installments, $stats) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for UTF-8

            // ✅ معلومات الطالب
            fputcsv($file, ['=== Student Information ===']);
            fputcsv($file, ['Student ID', $student->id]);
            fputcsv($file, ['Full Name', $student->lead->full_name ?? 'N/A']);
            fputcsv($file, ['Phone', $student->lead->phone ?? 'N/A']);
            fputcsv($file, ['Email', $student->lead->email ?? 'N/A']);
            fputcsv($file, ['University', $student->lead->university ?? 'N/A']);
            fputcsv($file, ['Faculty', $student->lead->faculty ?? 'N/A']);
            fputcsv($file, ['']);

            // ✅ الإحصائيات المالية
            fputcsv($file, ['=== Financial Summary ===']);
            fputcsv($file, ['Total Paid', number_format($stats['total_paid'], 2)]);
            fputcsv($file, ['Total Expected', number_format($stats['total_expected'], 2)]);
            fputcsv($file, ['Total Pending', number_format($stats['total_pending'], 2)]);
            fputcsv($file, ['Completion Rate', $stats['completion_rate'] . '%']);
            fputcsv($file, ['']);

            // ✅ التحويلات المالية
            fputcsv($file, ['=== Payment Transfers ===']);
            fputcsv($file, ['ID', 'Amount', 'Payment Method', 'Wallet', 'Date', 'Status']);
            foreach ($transfers as $transfer) {
                fputcsv($file, [
                    $transfer->id,
                    number_format($transfer->amount, 2),
                    $transfer->payment_method,
                    $transfer->toWallet?->name_ar ?? 'N/A',
                    $transfer->transferred_at?->format('Y-m-d H:i'),
                    $transfer->status
                ]);
            }
            fputcsv($file, ['']);

            // ✅ الأقساط
            fputcsv($file, ['=== Installments ===']);
            fputcsv($file, ['ID', 'Amount', 'Due Date', 'Status', 'Paid At', 'Course']);
            foreach ($installments as $installment) {
                fputcsv($file, [
                    $installment->id,
                    number_format($installment->amount, 2),
                    $installment->due_date,
                    $installment->status,
                    $installment->paid_at ?? 'N/A',
                    $installment->financialPlan->enrollment->courseInstance->course->title_ar ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}