<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SalaryDeduction;
use App\Models\SalaryDeductionInstallment;
use App\Models\Staff;

class SalaryDeductionInstallmentController extends Controller
{
    /**
     * عرض أقساط خصم معين
     */
    public function index(string $deductionId, Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }

        $deduction = SalaryDeduction::with('staff')->findOrFail($deductionId);
        
        $query = SalaryDeductionInstallment::where('deduction_id', $deductionId)
            ->orderBy('installment_number');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $installments = $query->paginate(20);

        return view('Admin.AdminControl.HR.Payroll.Deductions.Installments.index', 
            compact('deduction', 'installments'));
    }

    /**
     * عرض تفاصيل قسط معين
     */
    public function show(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }

        $installment = SalaryDeductionInstallment::with(['deduction.staff'])->findOrFail($id);

        return view('Admin.AdminControl.HR.Payroll.Deductions.Installments.show', 
            compact('installment'));
    }

    /**
     * تحديث حالة القسط (دفع/إلغاء)
     */
    public function updateStatus(Request $request, string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $installment = SalaryDeductionInstallment::findOrFail($id);

        // لا يمكن تعديل قسط مدفوع أو ملغى
        if (!in_array($installment->status, ['pending'])) {
            abort(403, __('HR.CannotModifyPaidInstallment'));
        }

        DB::transaction(function () use ($installment, $validated) {
            $oldStatus = $installment->status;
            $newStatus = $validated['status'];
            
            $installment->update([
                'status' => $newStatus,
                'paid_date' => $newStatus === 'paid' ? now() : null,
                'notes' => $validated['notes'] ?? $installment->notes,
            ]);

            // تحديث الخصم الرئيسي
            $deduction = $installment->deduction;
            
            if ($newStatus === 'paid' && $oldStatus !== 'paid') {
                // عند الدفع: زيادة المبلغ المخصوم، إنقاص المتبقي
                $deduction->increment('deducted_amount', $installment->amount);
                $deduction->decrement('remaining_amount', $installment->amount);
            } elseif ($oldStatus === 'paid' && $newStatus !== 'paid') {
                // عند التراجع عن الدفع: العكس
                $deduction->decrement('deducted_amount', $installment->amount);
                $deduction->increment('remaining_amount', $installment->amount);
            }

            // إذا اكتمل سداد كل الأقساط، تحديث حالة الخصم
            if ($deduction->remaining_amount <= 0) {
                $deduction->update(['status' => 'completed']);
            } elseif ($deduction->status === 'completed') {
                $deduction->update(['status' => 'active']);
            }
        });

        return back()->with('success', __('HR.InstallmentStatusUpdatedSuccessfully'));
    }

    /**
     * دفع قسط معين
     */
    public function markAsPaid(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }

        $installment = SalaryDeductionInstallment::findOrFail($id);

        if ($installment->status !== 'pending') {
            return back()->with('error', __('HR.InstallmentAlreadyPaid'));
        }

        DB::transaction(function () use ($installment) {
            $installment->update([
                'status' => 'paid',
                'paid_date' => now(),
            ]);

            // تحديث الخصم الرئيسي
            $deduction = $installment->deduction;
            $deduction->increment('deducted_amount', $installment->amount);
            $deduction->decrement('remaining_amount', $installment->amount);

            if ($deduction->remaining_amount <= 0) {
                $deduction->update(['status' => 'completed']);
            }
        });

        return back()->with('success', __('HR.InstallmentMarkedAsPaid'));
    }

    /**
     * إلغاء قسط معين
     */
    public function cancel(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }

        $installment = SalaryDeductionInstallment::findOrFail($id);

        if (!in_array($installment->status, ['pending'])) {
            return back()->with('error', __('HR.CannotCancelPaidInstallment'));
        }

        $installment->update([
            'status' => 'cancelled',
            'notes' => ($installment->notes ? $installment->notes . "\n" : '') . 'تم الإلغاء يدوياً',
        ]);

        // إعادة حساب الأقساط المتبقية للخصم (اختياري)
        // يمكن هنا إعادة توزيع المبلغ على الأقساط المتبقية

        return back()->with('success', __('HR.InstallmentCancelledSuccessfully'));
    }

    /**
     * إعادة إنشاء أقساط خصم (في حال الحاجة)
     */
    public function regenerate(string $deductionId)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }

        $deduction = SalaryDeduction::findOrFail($deductionId);

        if (!$deduction->is_installment) {
            return back()->with('error', __('HR.CannotRegenerateNonInstallment'));
        }

        // حذف الأقساط الحالية غير المدفوعة فقط
        SalaryDeductionInstallment::where('deduction_id', $deductionId)
            ->where('status', 'pending')
            ->delete();

        // إعادة إنشاء الأقساط
        $this->createInstallmentRecords($deduction);

        return back()->with('success', __('HR.InstallmentsRegeneratedSuccessfully'));
    }

    /**
     * دالة مساعدة لإنشاء سجلات الأقساط
     */
    private function createInstallmentRecords(SalaryDeduction $deduction): void
    {
        $count = $deduction->installments_count ?? 1;
        $value = $deduction->installment_value ?? ($deduction->total_amount / $count);
        $startDate = $deduction->start_date ? Carbon::parse($deduction->start_date) : now();
        
        for ($i = 1; $i <= $count; $i++) {
            // التحقق من عدم وجود القسط مسبقاً
            $exists = SalaryDeductionInstallment::where('deduction_id', $deduction->id)
                ->where('installment_number', $i)
                ->exists();

            if (!$exists) {
                SalaryDeductionInstallment::create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'deduction_id' => $deduction->id,
                    'installment_number' => $i,
                    'amount' => $value,
                    'due_date' => $startDate->copy()->addMonths($i - 1)->format('Y-m-d'),
                    'paid_date' => null,
                    'status' => 'pending',
                    'notes' => "القسط رقم {$i} من {$count}",
                ]);
            }
        }
    }
}