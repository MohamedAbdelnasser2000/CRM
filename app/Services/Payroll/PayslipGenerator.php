<?php

namespace App\Services\Payroll;

use App\Models\SalaryStructure;
use App\Models\PayrollCycle;
use App\Models\Payslip;
use App\Models\PayslipItem;
use App\Models\StaffAttendance;
use App\Models\SalaryDeduction;
use App\Models\SalaryDeductionInstallment;
use App\Models\SalaryBonus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PayslipGenerator
{
    /**
     * 🎯 توليد قسائم الرواتب لجميع الموظفين في دورة معينة
     * 
     * يحسب المستحقات بناءً على:
     * - هيكل الراتب (شهري/ساعي)
     * - الحضور الفعلي من جدول staff_attendance
     * - المكافآت المعتمدة في فترة الدورة
     * - الخصومات الثابتة والمقسطَة
     */
    public function generateForCycle(PayrollCycle $cycle): array
    {
        $generatedCount = 0;
        $failedCount = 0;
        $results = [];
        $errors = [];
        $warnings = [];

        Log::info("🔄 Starting payslip generation for cycle: {$cycle->id} ({$cycle->name})");
        Log::info("📅 Period: {$cycle->start_date} to {$cycle->end_date}");

        // جلب جميع هياكل الرواتب النشطة للموظفين
        $structures = SalaryStructure::with('staff')
            ->where('is_active', true)
            ->get();

        Log::info("📊 Found {$structures->count()} active salary structures");

        if ($structures->count() === 0) {
            Log::error("❌ No active salary structures found for cycle: {$cycle->id}");
            return [
                'generated' => 0,
                'total' => 0,
                'failed' => 0,
                'details' => [],
                'errors' => [],
                'warnings' => [],
                'error' => __('HR.NoActiveSalaryStructures'),
            ];
        }

        foreach ($structures as $structure) {
            try {
                Log::info("⚙️ Processing structure for staff: {$structure->staff_id}");

                DB::transaction(function () use ($cycle, $structure, &$generatedCount, &$results) {
                    
                    // ─────────────────────────────────────────────
                    // 1️⃣ حساب الراتب الأساسي من الحضور الفعلي
                    // ─────────────────────────────────────────────
                    $salaryData = $this->calculateBaseSalary($structure, $cycle);

                    // ─────────────────────────────────────────────
                    // 2️⃣ حساب إحصائيات الحضور (أيام العمل/الغياب/الإجازة)
                    // ─────────────────────────────────────────────
                    $attendanceStats = $this->calculateAttendanceStats(
                        $structure->staff_id,
                        $cycle->start_date->format('Y-m-d'),
                        $cycle->end_date->format('Y-m-d')
                    );

                    // ─────────────────────────────────────────────
                    // 3️⃣ إنشاء أو تحديث قسيمة الراتب
                    // ─────────────────────────────────────────────
                    $payslip = $this->createOrUpdatePayslip($structure, $cycle, $salaryData, $attendanceStats);

                    // ─────────────────────────────────────────────
                    // 4️⃣ تطبيق المكافآت المعتمدة في فترة الدورة ✅
                    // ─────────────────────────────────────────────
                    $this->applyApprovedBonuses($structure->staff_id, $payslip, $cycle);

                    // ─────────────────────────────────────────────
                    // 5️⃣ تطبيق الخصومات المعلقة في فترة الدورة ✅
                    // ─────────────────────────────────────────────
                    $this->applyPendingDeductions($structure->staff_id, $payslip, $cycle);

                    // ─────────────────────────────────────────────
                    // 6️⃣ إضافة بنود الراتب التفصيلية للقسيمة
                    // ─────────────────────────────────────────────
                    $this->createPayslipItems($payslip, $salaryData);

                    // ─────────────────────────────────────────────
                    // 7️⃣ تسجيل النتيجة
                    // ─────────────────────────────────────────────
                    $generatedCount++;
                    $results[] = [
                        'staff_id' => $structure->staff_id,
                        'staff_name' => $structure->staff?->full_name ?? 'Unknown',
                        'employee_number' => $structure->staff?->employee_number ?? null,
                        'payslip_id' => $payslip->id,
                        'payment_frequency' => $structure->payment_frequency,
                        'gross_salary' => $payslip->gross_salary,
                        'total_allowances' => $payslip->total_allowances,
                        'total_bonuses' => $payslip->total_bonuses,
                        'total_deductions' => $payslip->total_deductions,
                        'net_salary' => $payslip->net_salary,
                        'hours_worked' => $salaryData['hours_worked'],
                        'overtime_hours' => $salaryData['overtime_hours'],
                        'working_days' => $attendanceStats['working_days'],
                        'absent_days' => $attendanceStats['absent_days'],
                        'leave_days' => $attendanceStats['leave_days'],
                        'status' => 'success',
                    ];
                });
            } catch (\Exception $e) {
                $failedCount++;
                $errorMessage = $e->getMessage();
                
                // تمييز أخطاء "الراتب غير كافي" كتحذيرات وليس أخطاء فادحة
                if (str_contains($errorMessage, 'الراتب لا يكفي')) {
                    $warnings[] = [
                        'staff_id' => $structure->staff_id,
                        'staff_name' => $structure->staff?->full_name ?? 'Unknown',
                        'message' => $errorMessage,
                        'type' => 'insufficient_salary',
                    ];
                    Log::warning("⚠️ Payslip generation skipped for staff {$structure->staff_id}: {$errorMessage}");
                } else {
                    $errors[] = [
                        'staff_id' => $structure->staff_id,
                        'staff_name' => $structure->staff?->full_name ?? 'Unknown',
                        'error' => $errorMessage,
                        'trace' => $e->getTraceAsString(),
                        'type' => 'system_error',
                    ];
                    Log::error('❌ Payslip generation failed for staff ' . $structure->staff_id, [
                        'error' => $errorMessage,
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            }
        }

        Log::info("✅ Payslip generation completed: {$generatedCount} generated, {$failedCount} failed");

        return [
            'generated' => $generatedCount,
            'total' => $structures->count(),
            'failed' => $failedCount,
            'details' => $results,
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * ✅ حساب الراتب الأساسي حسب نوع الدفع (شهري/ساعي)
     */
    private function calculateBaseSalary(SalaryStructure $structure, PayrollCycle $cycle): array
    {
        $staffId = $structure->staff_id;
        $startDate = $cycle->start_date->format('Y-m-d');
        $endDate = $cycle->end_date->format('Y-m-d');

        // جلب إجمالي الساعات الفعلية من جدول الحضور
        $actualHours = StaffAttendance::where('staff_id', $staffId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->whereIn('status', ['present', 'late', 'overtime'])
            ->whereNotNull('hours_worked')
            ->sum('hours_worked');
        $actualHours = round($actualHours ?? 0, 2);

        // جلب الساعات الإضافية
        $overtimeHours = StaffAttendance::where('staff_id', $staffId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->where('status', 'overtime')
            ->whereNotNull('hours_worked')
            ->sum('hours_worked');
        $overtimeHours = round($overtimeHours ?? 0, 2);

        // حساب الأجر الأساسي حسب نوع الدفع
        if ($structure->payment_frequency === 'hourly') {
            // ✅ للعمال بالساعات: الساعات الفعلية × سعر الساعة
            $hourlyRate = $structure->hourly_rate ?? 0;
            $basicPay = 0;
            
            if ($hourlyRate > 0 && $actualHours > 0) {
                $basicPay = bcmul($actualHours, $hourlyRate, 2);
                // الإضافي يُحسب بـ 1.5 × السعر العادي
                $overtimePay = bcmul($overtimeHours, bcmul($hourlyRate, 1.5, 2), 2);
                $basicPay = bcadd($basicPay, $overtimePay, 2);
            }
        } else {
            // للأنظمة الأخرى (شهري/يومي/أسبوعي): الراتب كامل
            $basicPay = $this->calculateFixedFrequencyPay($structure, $actualHours);
        }

        // البدلات (ثابتة)
        $allowances = bcadd(
            bcadd($structure->housing_allowance ?? 0, $structure->transport_allowance ?? 0, 2),
            $structure->other_allowances ?? 0,
            2
        );

        // الخصومات الثابتة من هيكل الراتب
        $fixedDeductions = $structure->fixed_deductions ?? 0;

        // صافي الراتب الأساسي (قبل المكافآت والخصومات المعلقة)
        $netSalary = bcadd($basicPay, $allowances, 2);
        $netSalary = bcsub($netSalary, $fixedDeductions, 2);

        return [
            'hours_worked' => $actualHours,
            'overtime_hours' => $overtimeHours,
            'basic_pay' => round($basicPay, 2),
            'allowances' => round($allowances, 2),
            'fixed_deductions' => round($fixedDeductions, 2),
            'net_salary' => round(max(0, $netSalary), 2),
            'hourly_rate' => $structure->hourly_rate ?? 0,
        ];
    }

    /**
     * حساب الراتب للأنظمة الثابتة (شهري/أسبوعي/يومي)
     */
    private function calculateFixedFrequencyPay(SalaryStructure $structure, float $actualHours): float
    {
        $basicSalary = $structure->basic_salary ?? 0;
        
        return match($structure->payment_frequency) {
            'daily' => $this->calculateDailyPay($basicSalary, $actualHours, $structure->expected_days_per_period ?? 1),
            'weekly' => $this->calculateWeeklyPay($basicSalary, $actualHours, $structure->expected_days_per_period ?? 6),
            'monthly' => $basicSalary, // ✅ الراتب الشهري كامل بغض النظر عن الحضور
            default => $basicSalary,
        };
    }

    private function calculateDailyPay(float $dailyRate, float $actualHours, int $expectedDays): float
    {
        $expectedHoursPerDay = 8;
        $actualDays = $actualHours / $expectedHoursPerDay;
        return bcmul(min($actualDays, $expectedDays), $dailyRate, 2);
    }

    private function calculateWeeklyPay(float $weeklyRate, float $actualHours, int $expectedDays): float
    {
        $expectedHoursPerWeek = $expectedDays * 8;
        $completionRate = min(1, $actualHours / $expectedHoursPerWeek);
        return bcmul($completionRate, $weeklyRate, 2);
    }

    /**
     * ✅ حساب إحصائيات الحضور (أيام العمل، الغياب، الإجازة)
     */
    private function calculateAttendanceStats(string $staffId, string $startDate, string $endDate): array
    {
        $attendanceRecords = StaffAttendance::where('staff_id', $staffId)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->get();

        $workingDays = $attendanceRecords->whereIn('status', ['present', 'late', 'overtime'])->count();
        $leaveDays = $attendanceRecords->where('status', 'on_leave')->count();
        $absentFromRecords = $attendanceRecords->where('status', 'absent')->count();

        $totalDaysInPeriod = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        $expectedWorkingDays = $totalDaysInPeriod;
        $absentDays = max(0, $expectedWorkingDays - $workingDays - $leaveDays);

        if ($absentFromRecords > 0) {
            $absentDays = $absentFromRecords;
        }

        return [
            'working_days' => $workingDays,
            'absent_days' => $absentDays,
            'leave_days' => $leaveDays,
            'total_days' => $totalDaysInPeriod,
            'expected_working_days' => $expectedWorkingDays,
        ];
    }

    /**
     * ✅ إنشاء أو تحديث قسيمة الراتب
     */
    private function createOrUpdatePayslip(SalaryStructure $structure, PayrollCycle $cycle, array $salaryData, array $attendanceStats): Payslip
    {
        $existingPayslip = Payslip::where('staff_id', $structure->staff_id)
            ->where('payroll_cycle_id', $cycle->id)
            ->first();

        $payslipData = [
            'gross_salary' => $salaryData['basic_pay'],
            'total_allowances' => $salaryData['allowances'],
            'total_deductions' => $salaryData['fixed_deductions'],
            'total_bonuses' => 0, // سيتم تحديثه لاحقاً
            'net_salary' => $salaryData['net_salary'],
            'working_days' => $attendanceStats['working_days'],
            'absent_days' => $attendanceStats['absent_days'],
            'leave_days' => $attendanceStats['leave_days'],
            'overtime_hours' => $salaryData['overtime_hours'],
            'overtime_pay' => $salaryData['overtime_hours'] > 0 && $salaryData['hourly_rate'] > 0 
                ? $salaryData['overtime_hours'] * ($salaryData['hourly_rate'] * 1.5) 
                : 0,
            'status' => 'draft',
            'is_locked' => false,
        ];

        if ($existingPayslip) {
            $existingPayslip->update($payslipData);
            Log::info("🔄 Updated existing payslip: {$existingPayslip->id}");
            return $existingPayslip;
        } else {
            $payslipData = array_merge($payslipData, [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'staff_id' => $structure->staff_id,
                'payroll_cycle_id' => $cycle->id,
                'salary_structure_id' => $structure->id,
                'created_by' => Auth::guard('admin')->user()->uuid ?? null,
            ]);
            $payslip = Payslip::create($payslipData);
            Log::info("✨ Created new payslip: {$payslip->id}");
            return $payslip;
        }
    }

    /**
     * ✅ تطبيق المكافآت المعتمدة على قسيمة الراتب
     * 
     * - تجلب المكافآت المعتمدة التي تقع `bonus_date` ضمن فترة الدورة
     * - تضيف قيمة المكافأة إلى صافي الراتب و total_bonuses
     * - تحدّث حالة المكافأة إلى "paid" لمنع التكرار
     */
    private function applyApprovedBonuses(string $staffId, Payslip $payslip, PayrollCycle $cycle): void
    {
        // جلب المكافآت المعتمدة للموظف التي تقع ضمن فترة الدورة ولم تُدفع بعد
        $approvedBonuses = SalaryBonus::where('staff_id', $staffId)
            ->where('status', 'approved')
            ->where('bonus_date', '>=', $cycle->start_date)
            ->where('bonus_date', '<=', $cycle->end_date)
            ->whereDoesntHave('payslipItems', function($q) use ($payslip) {
                // استبعاد المكافآت التي أُضيفت بالفعل لقسيمة أخرى
                $q->where('payslip_id', '!=', $payslip->id);
            })
            ->get();

        $totalBonuses = 0;

        foreach ($approvedBonuses as $bonus) {
            $bonusAmount = $bonus->amount;

            // ✅ إضافة المكافأة إلى صافي الراتب
            $payslip->increment('net_salary', $bonusAmount);
            $payslip->increment('total_bonuses', $bonusAmount);
            
            $totalBonuses += $bonusAmount;

            // ✅ إضافة بند للمكافأة في تفاصيل القسيمة
            PayslipItem::create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'payslip_id' => $payslip->id,
                'item_name' => $bonus->title,
                'type' => 'earning',
                'category' => 'bonus',
                'amount' => $bonusAmount,
                'description' => $bonus->description ?? "مكافأة: {$bonus->type_label}",
                'reference_id' => $bonus->id,
                'reference_type' => SalaryBonus::class,
            ]);

            // ✅ تحديث حالة المكافأة إلى "مدفوعة" لمنع التكرار
            $bonus->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            Log::info("🎁 Applied bonus {$bonus->id} amount {$bonusAmount} to payslip {$payslip->id}");
        }

        if ($totalBonuses > 0) {
            Log::info("📈 Total bonuses applied to payslip {$payslip->id}: {$totalBonuses}");
        }
    }

    /**
     * ✅ تطبيق الخصومات المعلقة على قسيمة الراتب
     * 
     * - خصومات لمرة واحدة: تُخصم بالكامل إذا كان الراتب يكفي
     * - خصومات مقسطة: تُخصم قيمة القسط المستحق فقط من جدول salary_deduction_installments
     * - تمنع التوليد إذا كان الراتب < الخصم (خيار صارم)
     */
    private function applyPendingDeductions(string $staffId, Payslip $payslip, PayrollCycle $cycle): void
    {
        // جلب الخصومات النشطة للموظف التي لم تكتمل بعد وتقع ضمن فترة الدورة
        $activeDeductions = SalaryDeduction::where('staff_id', $staffId)
            ->where('status', 'active')
            ->where('remaining_amount', '>', 0)
            ->where(function($q) use ($cycle) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $cycle->end_date);
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $cycle->start_date);
            })
            ->get();

        $totalDeduction = 0;

        foreach ($activeDeductions as $deduction) {
            $deductionAmount = 0;

            if ($deduction->is_installment && $deduction->installment_value > 0) {
                // 🔹 نظام الأقساط: جلب القسط المستحق لهذه الدورة من جدول salary_deduction_installments
                $installment = SalaryDeductionInstallment::where('deduction_id', $deduction->id)
                    ->where('status', 'pending')
                    ->where('due_date', '<=', $cycle->end_date)
                    ->where('due_date', '>=', $cycle->start_date)
                    ->orderBy('installment_number')
                    ->first();

                if ($installment) {
                    $deductionAmount = $installment->amount;
                }
            } else {
                // 🔹 خصم لمرة واحدة: يخصم المبلغ المتبقي بالكامل
                $deductionAmount = $deduction->remaining_amount;
            }

            // ✅ الخيار الصارم: التحقق إذا كان الراتب يكفي للخصم
            if ($deductionAmount > 0) {
                if ($payslip->net_salary < $deductionAmount) {
                    // ❌ الراتب لا يكفي → منع التوليد وإظهار تحذير مفصل
                    throw new \Exception(
                        sprintf(
                            "الراتب لا يكفي لتغطية الخصم: '%s'\n" .
                            "صافي الراتب: %s ج.م | قيمة الخصم المطلوبة: %s ج.م | العجز: %s ج.م",
                            $deduction->title,
                            number_format($payslip->net_salary, 2),
                            number_format($deductionAmount, 2),
                            number_format($deductionAmount - $payslip->net_salary, 2)
                        )
                    );
                }

                // ✅ الراتب يكفي → تطبيق الخصم
                // تحديث الخصم الرئيسي
                $deduction->increment('deducted_amount', $deductionAmount);
                $deduction->decrement('remaining_amount', $deductionAmount);

                // إذا اكتمل السداد، تحديث حالة الخصم
                if ($deduction->remaining_amount <= 0.01) {
                    $deduction->update(['status' => 'completed']);
                    Log::info("✅ Deduction {$deduction->id} marked as completed");
                }

                // تحديث القسط إذا كان نظام أقساط
                if ($deduction->is_installment && isset($installment)) {
                    $installment->update([
                        'status' => 'paid',
                        'paid_date' => now(),
                    ]);
                    Log::info("💰 Applied installment #{$installment->installment_number} for deduction {$deduction->id}");
                }

                // خصم المبلغ من صافي الراتب
                $payslip->decrement('net_salary', $deductionAmount);
                $payslip->increment('total_deductions', $deductionAmount);
                
                $totalDeduction += $deductionAmount;

                // إضافة بند للخصم في تفاصيل القسيمة
                PayslipItem::create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'payslip_id' => $payslip->id,
                    'item_name' => $deduction->title,
                    'type' => 'deduction',
                    'category' => $deduction->type,
                    'amount' => $deductionAmount,
                    'description' => $deduction->reason,
                    'reference_id' => $deduction->id,
                    'reference_type' => SalaryDeduction::class,
                ]);

                Log::info("💸 Applied deduction {$deduction->id} amount {$deductionAmount} to payslip {$payslip->id}");
            }
        }

        if ($totalDeduction > 0) {
            Log::info("📉 Total deductions applied to payslip {$payslip->id}: {$totalDeduction}");
        }
    }

    /**
     * ✅ إنشاء بنود قسيمة الراتب التفصيلية
     */
    private function createPayslipItems(Payslip $payslip, array $salaryData): void
    {
        // حذف البنود القديمة إن وجدت (لضمان عدم التكرار عند التحديث)
        PayslipItem::where('payslip_id', $payslip->id)->delete();

        // ✅ البند الأساسي (الأجر حسب الساعات أو الراتب الثابت)
        PayslipItem::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'payslip_id' => $payslip->id,
            'item_name' => __('HR.BasicPay'),
            'type' => 'earning',
            'category' => 'basic_salary',
            'amount' => $salaryData['basic_pay'],
            'description' => $salaryData['hours_worked'] . ' ساعة عمل',
            'reference_id' => $payslip->salary_structure_id,
            'reference_type' => SalaryStructure::class,
        ]);

        // ✅ البدلات (إذا وجدت)
        if ($salaryData['allowances'] > 0) {
            PayslipItem::create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'payslip_id' => $payslip->id,
                'item_name' => __('HR.Allowances'),
                'type' => 'earning',
                'category' => 'allowances',
                'amount' => $salaryData['allowances'],
                'description' => __('HR.TotalAllowances'),
            ]);
        }

        // ✅ الخصومات الثابتة من هيكل الراتب (غير المعلقة)
        if ($salaryData['fixed_deductions'] > 0) {
            PayslipItem::create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'payslip_id' => $payslip->id,
                'item_name' => __('HR.FixedDeductions'),
                'type' => 'deduction',
                'category' => 'fixed_deductions',
                'amount' => $salaryData['fixed_deductions'],
                'description' => __('HR.FixedDeductions'),
            ]);
        }

        // ✅ ساعات العمل الإضافي (إذا وجدت)
        if ($salaryData['overtime_hours'] > 0 && $salaryData['hourly_rate'] > 0) {
            $overtimeRate = $salaryData['hourly_rate'] * 1.5;
            $overtimePay = $salaryData['overtime_hours'] * $overtimeRate;
            
            if ($overtimePay > 0) {
                PayslipItem::create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'payslip_id' => $payslip->id,
                    'item_name' => __('HR.OvertimePay'),
                    'type' => 'earning',
                    'category' => 'overtime',
                    'amount' => $overtimePay,
                    'description' => "{$salaryData['overtime_hours']} ساعة إضافي × " . number_format($overtimeRate, 2),
                ]);
            }
        }

        // ⚠️ ملاحظة: 
        // - خصومات الـ SalaryDeduction تُضاف تلقائياً عبر applyPendingDeductions()
        // - مكافآت الـ SalaryBonus تُضاف تلقائياً عبر applyApprovedBonuses()
        // لذا لا نضيفها هنا لتجنب التكرار
    }

    /**
     * 🔍 حساب راتب موظف معين لفترة معينة (للمعاينة فقط)
     * 
     * @return array يحتوي على جميع مكونات الراتب للمعاينة
     */
    public function calculateForStaff(string $staffId, string $startDate, string $endDate): array
    {
        $structure = SalaryStructure::where('staff_id', $staffId)
            ->where('is_active', true)
            ->first();

        if (!$structure) {
            return ['error' => __('HR.NoSalaryStructureFound')];
        }

        // حساب الراتب الأساسي من الحضور
        $salaryData = $this->calculateBaseSalary($structure, (object)[
            'start_date' => Carbon::parse($startDate),
            'end_date' => Carbon::parse($endDate),
        ]);

        // حساب المكافآت المعتمدة في الفترة (للمعاينة فقط - لا نحدّث الحالة)
        $totalBonuses = SalaryBonus::where('staff_id', $staffId)
            ->where('status', 'approved')
            ->where('bonus_date', '>=', $startDate)
            ->where('bonus_date', '<=', $endDate)
            ->sum('amount');

        // حساب الخصومات المتوقعة في الفترة (للمعاينة فقط)
        $expectedDeductions = SalaryDeduction::where('staff_id', $staffId)
            ->where('status', 'active')
            ->where('remaining_amount', '>', 0)
            ->where(function($q) use ($startDate, $endDate) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $endDate);
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $startDate);
            })
            ->get()
            ->sum(function($d) use ($startDate, $endDate) {
                if ($d->is_installment) {
                    // جلب قيمة القسط المستحق
                    $installment = SalaryDeductionInstallment::where('deduction_id', $d->id)
                        ->where('status', 'pending')
                        ->whereBetween('due_date', [$startDate, $endDate])
                        ->first();
                    return $installment?->amount ?? 0;
                }
                return $d->remaining_amount;
            });

        // حساب صافي الراتب النهائي للمعاينة
        $netSalary = bcadd($salaryData['net_salary'], $totalBonuses ?? 0, 2);
        $netSalary = bcsub($netSalary, $expectedDeductions ?? 0, 2);

        return [
            ...$salaryData,
            'net_salary' => round(max(0, $netSalary), 2),
            'total_bonuses' => round($totalBonuses ?? 0, 2),
            'expected_deductions' => round($expectedDeductions ?? 0, 2),
            'breakdown' => [
                'basic_pay' => $salaryData['basic_pay'],
                'allowances' => $salaryData['allowances'],
                'bonuses' => $totalBonuses ?? 0,
                'deductions' => ($salaryData['fixed_deductions'] ?? 0) + ($expectedDeductions ?? 0),
                'overtime' => $salaryData['overtime_hours'] > 0 ? 
                    ($salaryData['overtime_hours'] * (($salaryData['hourly_rate'] ?? 0) * 1.5)) : 0,
            ],
        ];
    }

    /**
     * 🧮 حساب إجمالي مستحقات موظف في فترة معينة (تقرير شامل)
     * 
     * @return array تقرير مفصل بجميع مكونات الراتب
     */
    public function calculateFullEntitlements(string $staffId, string $startDate, string $endDate): array
    {
        $structure = SalaryStructure::where('staff_id', $staffId)
            ->where('is_active', true)
            ->first();

        if (!$structure) {
            return ['error' => __('HR.NoSalaryStructureFound')];
        }

        // 1️⃣ حساب الراتب من الحضور
        $attendanceData = $this->calculateBaseSalary($structure, (object)[
            'start_date' => Carbon::parse($startDate),
            'end_date' => Carbon::parse($endDate),
        ]);

        // 2️⃣ حساب المكافآت
        $bonuses = SalaryBonus::where('staff_id', $staffId)
            ->where('status', 'approved')
            ->whereBetween('bonus_date', [$startDate, $endDate])
            ->get()
            ->map(function($b) {
                return [
                    'id' => $b->id,
                    'title' => $b->title,
                    'type' => $b->type_label,
                    'amount' => $b->amount,
                    'date' => $b->bonus_date,
                ];
            });

        // 3️⃣ حساب الخصومات
        $deductions = SalaryDeduction::where('staff_id', $staffId)
            ->where('status', 'active')
            ->where('remaining_amount', '>', 0)
            ->get()
            ->map(function($d) use ($startDate, $endDate) {
                $amount = 0;
                if ($d->is_installment) {
                    $installment = SalaryDeductionInstallment::where('deduction_id', $d->id)
                        ->where('status', 'pending')
                        ->whereBetween('due_date', [$startDate, $endDate])
                        ->first();
                    $amount = $installment?->amount ?? 0;
                } else {
                    $amount = $d->remaining_amount;
                }
                return [
                    'id' => $d->id,
                    'title' => $d->title,
                    'type' => $d->type_label,
                    'amount' => $amount,
                    'remaining' => $d->remaining_amount,
                ];
            });

        // 4️⃣ حساب الإضافي
        $overtimePay = 0;
        if ($attendanceData['overtime_hours'] > 0 && $structure->hourly_rate) {
            $overtimePay = $attendanceData['overtime_hours'] * ($structure->hourly_rate * 1.5);
        }

        // 5️⃣ الحساب النهائي
        $totalEarnings = bcadd($attendanceData['basic_pay'], $attendanceData['allowances'], 2);
        $totalEarnings = bcadd($totalEarnings, array_sum($bonuses->pluck('amount')->toArray()), 2);
        $totalEarnings = bcadd($totalEarnings, $overtimePay, 2);
        
        $totalDeductions = bcadd($attendanceData['fixed_deductions'], array_sum($deductions->pluck('amount')->toArray()), 2);
        
        $netSalary = bcsub($totalEarnings, $totalDeductions, 2);

        return [
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
            'employee' => [
                'id' => $staffId,
                'name' => $structure->staff?->full_name,
                'employee_number' => $structure->staff?->employee_number,
            ],
            'salary_structure' => [
                'frequency' => $structure->payment_frequency,
                'hourly_rate' => $structure->hourly_rate,
                'basic_salary' => $structure->basic_salary,
            ],
            'attendance' => [
                'hours_worked' => $attendanceData['hours_worked'],
                'overtime_hours' => $attendanceData['overtime_hours'],
                'working_days' => $attendanceData['working_days'] ?? 0,
            ],
            'earnings' => [
                'basic_pay' => $attendanceData['basic_pay'],
                'allowances' => $attendanceData['allowances'],
                'bonuses' => $bonuses->sum('amount'),
                'overtime' => $overtimePay,
                'total' => $totalEarnings,
                'details' => [
                    'bonuses' => $bonuses,
                ],
            ],
            'deductions' => [
                'fixed' => $attendanceData['fixed_deductions'],
                'pending' => $deductions->sum('amount'),
                'total' => $totalDeductions,
                'details' => $deductions,
            ],
            'summary' => [
                'gross' => $totalEarnings,
                'net' => max(0, $netSalary),
                'currency' => config('settings.currency_symbol') ?? 'EGP',
            ],
        ];
    }
}