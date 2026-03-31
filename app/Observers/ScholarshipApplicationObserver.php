<?php

namespace App\Observers;

use App\Models\ScholarshipApplication;
use App\Notifications\ScholarshipApplicationReviewed;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ScholarshipApplicationObserver
{
    /**
     * Handle the ScholarshipApplication "created" event.
     */
    public function created(ScholarshipApplication $application): void
    {
        Log::info('Scholarship application created', [
            'application_id' => $application->id,
            'lead_id' => $application->lead_id,
            'program_id' => $application->scholarship_program_id
        ]);
        
        // إشعار للمسؤولين بوجود طلب جديد (اختياري)
        // \App\Models\Admin::whereHasRole('scholarship_reviewer')
        //     ->get()
        //     ->each(fn($admin) => $admin->notify(new NewScholarshipApplication($application)));
        
        Cache::forget('scholarship_application_stats');
    }

    /**
     * Handle the ScholarshipApplication "updated" event.
     */
    public function updated(ScholarshipApplication $application): void
    {
        // لو الحالة اتغيرت لـ approved، أرسل إشعار للطالب
        if ($application->isDirty('status') && $application->is_approved) {
            Log::info('Scholarship application approved', [
                'application_id' => $application->id,
                'granted_percent' => $application->granted_percent
            ]);
            
            // إشعار للطالب
            if ($application->lead && $application->lead->user) {
                $application->lead->user->notify(
                    new ScholarshipApplicationReviewed($application)
                );
            }
            
            // لو في Enrollment مرتبط، حدث الـ Financial Plan
            $this->updateEnrollmentFinancialPlan($application);
        }
        
        // لو الحالة اتغيرت لـ rejected، سجل سبب الرفض
        if ($application->isDirty('status') && $application->is_rejected) {
            Log::info('Scholarship application rejected', [
                'application_id' => $application->id,
                'reason' => $application->rejection_reason
            ]);
        }
        
        Cache::forget('scholarship_application_stats');
    }

    /**
     * تحديث الخطة المالية للتسجيل لو في منحة مقبولة.
     */
    private function updateEnrollmentFinancialPlan(ScholarshipApplication $application): void
    {
        // البحث عن Enrollment مرتبط بالـ Lead ونفس برنامج المنحة
        $enrollment = \App\Models\Enrollment::where('student_id', $application->lead->student?->id)
            ->whereHas('courseInstance', function($q) use ($application) {
                // هنا ممكن تضيف فلتر للكورسات المرتبطة بالمنحة
            })
            ->first();
        
        if ($enrollment && $application->granted_percent) {
            // تحديث الخطة المالية لو موجودة
            $plan = $enrollment->financialPlan;
            if ($plan && $plan->plan_type === 'scholarship') {
                $plan->update([
                    'total_amount_after_discount' => 
                        $enrollment->courseInstance->final_price * (1 - $application->granted_percent / 100)
                ]);
            }
        }
    }

    /**
     * Handle the ScholarshipApplication "deleted" event.
     */
    public function deleted(ScholarshipApplication $application): void
    {
        // حذف الملفات المرفقة لو في
        if (config('filesystems.default') === 'public') {
            $path = 'scholarship-applications/' . $application->id;
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->deleteDirectory($path);
            }
        }
        
        Cache::forget('scholarship_application_stats');
    }
}