<?php

namespace App\Http\Controllers\Admin\Accounting\Transferredfunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransferredFund; // ✅ تأكد من وجود هذا الموديل أو عدله حسب مشروعك
use App\Models\Payment;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Lead;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TransferredfundsController extends Controller
{
    /**
     * عرض قائمة الأموال المحولة والمدخلة للخزنة
     * نفس منطق leadstostudentsController
     */
    public function index(Request $request)
    {
        // ✅ التحقق من الصلاحية
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_transferred_funds')) {
            abort(403, __('Unauthorized access'));
        }

        // ✅ بناء الاستعلام الأساسي
        $query = TransferredFund::query()
            ->where('status', 'completed') // ✅ فقط الأموال التي تم تحويلها فعلياً
            ->where('entered_treasury', true) // ✅ التي دخلت الخزنة فعلياً
            ->with([
                'payer:id,name,phone,email', // ✅ جهة الدفع (طالب/عميل)
                'receiver:id,name,department', // ✅ المستلم في المحاسبة
                'payment:id,amount,payment_method,transaction_id',
                'enrollment:id,student_id,course_instance_id,paid_amount',
                'enrollment.student.lead:id,full_name,phone',
            ])
            ->latest('transferred_at');

        // ✅ فلترة البحث (باسم الدافع أو البريد أو الهاتف)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('payer', function($qp) use ($searchTerm) {
                        $qp->where('name', 'LIKE', "%{$searchTerm}%")
                          ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                          ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
                    })
                    ->orWhere('transaction_reference', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('notes', 'LIKE', "%{$searchTerm}%");
            });
        }

        // ✅ فلترة حسب طريقة الدفع
        if ($request->filled('payment_method')) {
            $query->whereHas('payment', function($q) use ($request) {
                $q->where('payment_method', $request->payment_method);
            });
        }

        // ✅ فلترة حسب المبلغ (من - إلى)
        if ($request->filled('amount_from')) {
            $query->where('amount', '>=', $request->amount_from);
        }
        if ($request->filled('amount_to')) {
            $query->where('amount', '<=', $request->amount_to);
        }

        // ✅ فلترة حسب تاريخ التحويل
        if ($request->filled('date_from')) {
            $query->whereDate('transferred_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transferred_at', '<=', $request->date_to);
        }

        // ✅ فلترة حسب الموظف المستلم
        if ($request->filled('receiver_id')) {
            $query->where('receiver_id', $request->receiver_id);
        }

        // ✅ تنفيذ الاستعلام مع الترقيم
        $transfers = $query->paginate($request->per_page ?? 15)->withQueryString();

        // ✅ حساب الإحصائيات (مع الكاش مثل المثال)
        $stats = Cache::remember('accounting_transferred_funds_stats_'.Auth::guard('admin')->id(), 3600, function() {
            return [
                'total' => TransferredFund::where('status', 'completed')
                    ->where('entered_treasury', true)->count(),
                
                'total_amount' => TransferredFund::where('status', 'completed')
                    ->where('entered_treasury', true)->sum('amount'),
                
                'today' => TransferredFund::where('status', 'completed')
                    ->where('entered_treasury', true)
                    ->whereDate('transferred_at', today())->count(),
                
                'today_amount' => TransferredFund::where('status', 'completed')
                    ->where('entered_treasury', true)
                    ->whereDate('transferred_at', today())->sum('amount'),
                
                'pending' => TransferredFund::where('status', 'pending')->count(),
            ];
        });

        // ✅ جلب البيانات للقوائم المنسدلة في الفلتر
        $receivers = Admin::whereHas('roles', function($q) {
                $q->where('name', 'accountant')
                  ->orWhere('name', 'finance_manager')
                  ->orWhere('name', 'super_admin');
            })
            ->active()
            ->get(['id', 'name', 'department']);

        $paymentMethods = ['cash', 'bank_transfer', 'visa', 'vodafone_cash', 'instapay', 'other'];

        return view('Admin.AdminControl.accounting.TransferredFunds.index', compact(
            'transfers', 
            'stats', 
            'receivers', 
            'paymentMethods',
            'request'
        ));
    }
    /**
     * عرض تفاصيل تحويل مالي معين
     */
    public function show(TransferredFund $transfer)
{
    // ✅ 1. التحقق من الصلاحيات
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_transferred_funds')) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ 2. تحميل العلاقات (Eager Loading) مع العلاقات المتداخلة
    $transfer->load([
        'fromWallet:id,name_ar,name_en,account_number,current_balance,currency,type',
        'toWallet:id,name_ar,name_en,account_number,current_balance,currency,type',
        'payer', // MorphTo: قد يكون Student, Lead, Admin...
        
        // ✅ تحميل بيانات المستلم
        'receiver:id,name,email,position', 
        
        // ✅ تحميل بيانات التسجيل والكورس المرتبط به (Nested Loading)
        'enrollment:id,uuid,student_id,course_id,status,enrolled_at,price_paid,price_remaining',
        'enrollment.course:id,uuid,name_ar,name_en,price,start_date,end_date,schedule',
        'enrollment.student:id,uuid,name,email,phone', // بيانات الطالب من جدول التسجيل
        
        'treasuryEntry:id,treasury_id,amount,entry_type,notes',
        'creator:id,name,email',
    ]);

    // ✅ 3. معالجة علاقة Payment بشكل آمن
    if (class_exists(\App\Models\Payment::class)) {
        $transfer->loadMissing('payment:id,amount,method,status');
    }

    // ✅ 4. تحضير بيانات العرض
    
    // رابط الإيصال
    $receiptUrl = $transfer->receipt_image_path 
        ? asset('storage/' . $transfer->receipt_image_path) 
        : null;

    // معالجة بيانات المحول (Payer) - دعم Polymorphic
    $payerInfo = [
        'name'  => $transfer->payer?->name ?? $transfer->payer?->full_name ?? 'غير معروف',
        'email' => $transfer->payer?->email ?? '-',
        'phone' => $transfer->payer?->phone ?? '-',
        'type'  => $transfer->payer_type,
        'id'    => $transfer->payer_id,
    ];

    // ✅ 5. إرجاع الـ View مع متغيرات إضافية
    return view('Admin.AdminControl.accounting.TransferredFunds.show', compact(
        'transfer',
        'receiptUrl',
        'payerInfo'
        // لا حاجة لإضافة enrollment/course يدوياً، فهي موجودة داخل $transfer
    ));
}
    /**
     * تصدير القائمة إلى Excel
     * نفس منطق export في leadstostudentsController
     */
    public function export(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('export_transferred_funds')) {
            abort(403, __('Unauthorized access'));
        }

        $query = TransferredFund::query()
            ->where('status', 'completed')
            ->where('entered_treasury', true)
            ->with([
                'payer:id,name,phone,email',
                'receiver:id,name,department',
                'payment:id,amount,payment_method,transaction_id',
                'enrollment.student.lead:id,full_name',
            ]);

        // ✅ تطبيق نفس فلاتر index على التصدير
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('payer', function($qp) use ($searchTerm) {
                        $qp->where('name', 'LIKE', "%{$searchTerm}%");
                    })
                    ->orWhere('transaction_reference', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transferred_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transferred_at', '<=', $request->date_to);
        }

        // ✅ هنا تضع كود التصدير الفعلي (مثلاً باستخدام Laravel Excel)
        // return (new TransferredFundsExport($query->get()))->download('transferred_funds.xlsx');

        return back()->with('info', __('Export feature is under development. Data filtered: :count records', [
            'count' => $query->count()
        ]));
    }

    /**
     * تحديث حالة التحويل (تأكيد دخول الخزنة / تغيير الحالة)
     * نفس منطق updateStatus في leadstostudentsController
     */
    public function updateStatus(Request $request, TransferredFund $transfer)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_transferred_funds')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,completed,cancelled,refunded',
            'entered_treasury' => 'nullable|boolean',
            'treasury_notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $updateData = [
                'status' => $request->status,
                'updated_by' => Auth::guard('admin')->id() ?? null,
            ];

            // ✅ إذا تم تأكيد دخول الخزنة
            if ($request->has('entered_treasury')) {
                $updateData['entered_treasury'] = $request->entered_treasury;
                $updateData['treasury_confirmed_at'] = $request->entered_treasury ? now() : null;
                
                if ($request->filled('treasury_notes')) {
                    $updateData['treasury_notes'] = $request->treasury_notes;
                }
            }

            $transfer->update($updateData);

            // ✅ إذا كان التحويل مرتبط بقيد خزنة، قم بتحديثه أيضاً
            if ($transfer->treasury_entry_id && $request->has('entered_treasury')) {
                \App\Models\TreasuryEntry::where('id', $transfer->treasury_entry_id)
                    ->update([
                        'status' => $request->entered_treasury ? 'confirmed' : 'pending',
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();
            
            // ✅ مسح كاش الإحصائيات
            Cache::forget('accounting_transferred_funds_stats_'.Auth::guard('admin')->id());

            return back()->with('success', __('Transfer status updated successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update transfer status', [
                'transfer_id' => $transfer->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::guard('admin')->id(),
            ]);
            return back()->with('error', __('Failed to update status: :error', ['error' => $e->getMessage()]));
        }
    }

    /**
     * إعادة تعيين كاش الإحصائيات
     * نفس منطق refreshStats في leadstostudentsController
     */
    public function refreshStats()
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('refresh_accounting_stats')) {
            abort(403);
        }

        Cache::forget('accounting_transferred_funds_stats_'.Auth::guard('admin')->id());
        
        return back()->with('success', __('Statistics cache refreshed successfully.'));
    }

    /**
     * ✅ دالة إضافية: تأكيد دخول مبلغ للخزنة يدوياً
     * (مفيدة إذا وصل المال فعلياً ولكن لم يُسجل تلقائياً)
     */
    public function confirmTreasuryEntry(Request $request, TransferredFund $transfer)
{
    // ✅ التحقق من الصلاحيات
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('confirm_treasury_entry')) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ التحقق من صحة البيانات
    $validator = Validator::make($request->all(), [
        'treasury_id' => 'required|exists:treasuries,id',
        'entry_notes' => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    DB::beginTransaction();
    try {
        // ✅ تحديد اسم المحول (مع التعامل مع القيم الفارغة)
        $payerName = $transfer->payer?->name ?? 'غير معروف';
        
        // ✅ إنشاء قيد خزنة جديد
        $treasuryEntry = \App\Models\TreasuryEntry::create([
            'treasury_id' => $request->treasury_id,
            'amount' => $transfer->amount,
            'entry_type' => 'incoming',
            'reference_type' => get_class($transfer),
            'reference_id' => $transfer->id,
            'entry_date' => now(),
            // ✅ تم إصلاح السطر التالي باستخدام الدمج لتجنب خطأ الـ Syntax
            'notes' => $request->entry_notes ?? "تحويل مدفوع من " . $payerName,
            'created_by' => Auth::guard('admin')->id(),
        ]);

        // ✅ تحديث حالة التحويل
        $transfer->update([
            'entered_treasury' => true,
            'treasury_entry_id' => $treasuryEntry->id,
            'treasury_confirmed_at' => now(),
            'status' => 'completed',
        ]);

        DB::commit();
        
        // ✅ مسح الكاش الخاص بالإحصائيات
        Cache::forget('accounting_transferred_funds_stats_'.Auth::guard('admin')->id());

        return back()->with('success', __('Amount confirmed and added to treasury successfully.'));

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Failed to confirm treasury entry', [
            'transfer_id' => $transfer->id,
            'error' => $e->getMessage(),
        ]);
        
        return back()->with('error', __('Failed to confirm entry: :error', ['error' => $e->getMessage()]));
    }
}
}