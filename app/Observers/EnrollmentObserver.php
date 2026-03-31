<?php

namespace App\Observers;

use App\Models\Admin;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewEnrollmentNotification;

class EnrollmentObserver
{
    /**
     * عند إنشاء تسجيل جديد — نرسل إشعارًا للمدراء المعنيين
     */
    public function created(Enrollment $enrollment)
{
    if ($enrollment->status !== 'dropped') {
        $enrollment->courseInstance()->increment('enrolled_count');
    }
}

public function deleted(Enrollment $enrollment)
{
    if ($enrollment->status !== 'dropped') {
        $enrollment->courseInstance()->decrement('enrolled_count');
    }
}

public function updated(Enrollment $enrollment)
{
    $original = $enrollment->getOriginal('status');
    $current = $enrollment->status;

    if ($original === 'dropped' && $current !== 'dropped') {
        $enrollment->courseInstance()->increment('enrolled_count');
    } elseif ($original !== 'dropped' && $current === 'dropped') {
        $enrollment->courseInstance()->decrement('enrolled_count');
    }
}
}