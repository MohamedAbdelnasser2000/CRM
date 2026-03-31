<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use Carbon\Carbon;

class RollOverLeaveBalances implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * عدد محاولات إعادة المحاولة في حال الفشل.
     */
    public $tries = 3;

    /**
     * مهلة تنفيذ المهمة (ثانية).
     */
    public $timeout = 1800; // 30 دقيقة

    /**
     * السنة التي سيتم الترحيل منها.
     * إذا كانت null، فسيتم استخدام السنة السابقة تلقائيًا.
     *
     * @var int|null
     */
    protected $fromYear;

    /**
     * السنة التي سيتم الترحيل إليها.
     * إذا كانت null، فسيتم استخدام السنة الحالية تلقائيًا.
     *
     * @var int|null
     */
    protected $toYear;

    /**
     * إنشاء مهمة جديدة.
     *
     * @param int|null $fromYear
     * @param int|null $toYear
     */
    public function __construct(?int $fromYear = null, ?int $toYear = null)
    {
        $this->fromYear = $fromYear ?? now()->year - 1;
        $this->toYear = $toYear ?? now()->year;
    }

    /**
     * تنفيذ مهمة ترحيل الأرصدة.
     *
     * @return void
     */
    public function handle()
    {
        Log::info("بدء ترحيل أرصدة الإجازات من {$this->fromYear} إلى {$this->toYear}");

        // جلب جميع أنواع الإجازات التي تسمح بالترحيل
        $leaveTypesThatCanAccrue = LeaveType::where('can_accrue', true)->pluck('id')->toArray();

        if (empty($leaveTypesThatCanAccrue)) {
            Log::info("لا توجد أنواع إجازات تسمح بالترحيل.");
            return;
        }

        // جلب جميع الأرصدة من السنة المصدر
        $balances = LeaveBalance::with('staff', 'leaveType')
            ->where('for_year', $this->fromYear)
            ->whereIn('leave_type_id', $leaveTypesThatCanAccrue)
            ->cursor(); // استخدام cursor() لتقليل استهلاك الذاكرة

        $processed = 0;
        $skipped = 0;

        foreach ($balances as $balance) {
            try {
                $remaining = $balance->remaining;
                if ($remaining <= 0) {
                    $skipped++;
                    continue;
                }

                // البحث عن الرصيد في السنة الهدف
                $currentBalance = LeaveBalance::firstOrNew([
                    'staff_id' => $balance->staff_id,
                    'leave_type_id' => $balance->leave_type_id,
                    'for_year' => $this->toYear,
                ]);

                // إذا كان رصيدًا جديدًا، فاستخدم القيم الافتراضية
                if (!$currentBalance->exists) {
                    $defaultDays = $balance->leaveType->default_days_per_year ?? 0;
                    $currentBalance->total_allocated = $defaultDays;
                    $currentBalance->used = 0;
                }

                // ⚠️ قاعدة مرنة: تحديد الحد الأقصى للترحيل (اختياري)
                // يمكنك تعديل هذه القيمة حسب سياسة شركتك
                $maxCarryOver = 10; // مثال: لا يمكن ترحيل أكثر من 10 أيام
                $carryOverAmount = min($remaining, $maxCarryOver);

                // تحديث الرصيد الكلي في السنة الجديدة
                $currentBalance->total_allocated += $carryOverAmount;
                $currentBalance->save();

                $processed++;

                Log::info("تم ترحيل {$carryOverAmount} يوم(أيام) من نوع '{$balance->leaveType->name}' للموظف {$balance->staff->first_name} {$balance->staff->last_name}");

            } catch (\Exception $e) {
                Log::error("خطأ في ترحيل رصيد الموظف {$balance->staff_id}: " . $e->getMessage());
                // لا نوقف العملية كاملة بسبب خطأ في سجل واحد
                continue;
            }
        }

        Log::info("اكتمل الترحيل: {$processed} رصيد تم تحديثه، {$skipped} تم تخطيه (لا يوجد رصيد متبقي).");
    }

    /**
     * معالجة الفشل بعد استنفاد جميع المحاولات.
     *
     * @param \Throwable $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        Log::error("فشل نهائي في ترحيل أرصدة الإجازات: " . $exception->getMessage());
        // يمكنك إرسال إشعار إلى المسؤول هنا
    }
}