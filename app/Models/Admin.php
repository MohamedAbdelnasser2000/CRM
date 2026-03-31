<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\Role;
use App\Models\Contact;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Department;
use App\Models\Course;
use App\Models\CourseInstance;
use App\Models\Enrollment;
use App\Models\AttendancePermission;
use App\Models\OvertimeRecord;
use App\Models\AttendanceLog;
use App\Models\Attachment;
use App\Models\PaymentReceiptEmail;
use App\Models\PaymentReminder;
use App\Models\SalesAgentDailyPerformance;
use App\Models\CallScript;
use App\Models\CallScriptUsage;
use App\Models\CallRecord;
use App\Models\CallReview;
use App\Models\CallActivity;
use App\Models\Lead;
use App\Models\AdminWorkSession;

class Admin extends Authenticatable
{
    use SoftDeletes, HasFactory, Notifiable; 
    use HasUuids;

    // 👇 أضف هذه الأسطر الثلاثة
    protected $primaryKey = 'uuid';      // تحديد uuid كمفتاح أساسي
    public $incrementing = false;        // إيقاف التزايد التلقائي
    protected $keyType = 'string';       // تحديد نوع المفتاح كنص (لأن UUID عبارة عن string)

    protected $fillable = [
        'uuid',
        'name', 'position', 'phone', 'gender', 'email','emailnotifi' , 'password', 
        'is_super_admin', 'is_active', 'avatar', 'created_by',
        'last_login_at', 'last_login_ip',
        'two_factor_secret', 'two_factor_recovery_codes'
    ];
    
    protected $hidden = [
        'password', 'remember_token',
        'two_factor_secret', 'two_factor_recovery_codes'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_super_admin' => 'boolean',
        'is_active' => 'boolean', 
        'last_login_at' => 'datetime',
    ];
    // في ملف: app/Models/Admin.php

/**
 * ✅ بدء جلسة عمل جديدة - إنشاء جلسة جديدة دائماً
 */
public function startWorkSession(string $workMode, ?string $notes = null): \App\Models\AdminWorkSession
{
    // 🔹 1. إنهاء أي جلسة نشطة سابقة أولاً
    $activeSession = $this->workSessions()
        ->whereNull('logout_time')
        ->first();
    
    if ($activeSession) {
        $activeSession->endSession();
        Log::info('Ended previous active session before starting new one', [
            'previous_session_id' => $activeSession->id,
        ]);
    }
    
    // 🔹 2. إنشاء جلسة جديدة دائماً (لمنع مشاكل إعادة الاستخدام)
    $session = $this->workSessions()->create([
        'login_time' => now(),
        'ip_address' => request()?->ip(),
        'user_agent' => request()?->userAgent(),
        'device_name' => request()?->header('X-Device-Name'),
        'work_mode' => $workMode,
        'notes' => $notes,
        'created_by' => $this->uuid,
    ]);
    
    Log::info('Created new work session', [
        'session_id' => $session->id,
        'login_time' => $session->login_time,
        'admin_uuid' => $this->uuid,
    ]);
    
    // 🔹 3. تحديث بيانات المسؤول السريعة
    $this->update([
        'last_login_at' => now(),
        'last_login_ip' => request()?->ip(),
        'work_mode' => $workMode,
    ]);
    
    return $session;
}

/**
 * ✅ العلاقة: الجلسة النشطة الحالية (مُصححة)
 */
public function activeWorkSession()
{
    return $this->hasOne(\App\Models\AdminWorkSession::class, 'admin_id', 'uuid')
                ->whereNull('logout_time')
                ->orderBy('login_time', 'desc'); // ✅ استخدام orderBy بدلاً من latestOfMany
}

/**
 * ✅ هل هذا المسؤول يعمل عن بُعد حالياً؟
 */
public function isWorkingRemotely(): bool
{
    $active = $this->activeWorkSession;
    return $this->work_mode === 'remote' && $active !== null && $active->logout_time === null;
}
    // في ملف: app/Models/Admin.php

    // ═══════════════════════════════════════════════════════════
    // 🔹 أضف/حدّث هذه العلاقات والدوال
    // ═══════════════════════════════════════════════════════════

    /**
     * ✅ العلاقة: جلسات العمل لهذا المسؤول
     */
    public function workSessions()
    {
        return $this->hasMany(\App\Models\AdminWorkSession::class, 'admin_id', 'uuid');
    }

    // في ملف: app/Models/Admin.php
 

/**
 * ✅ العلاقة: جلسة اليوم الحالية (نشطة أو منتهية)
 */
public function todayWorkSession()
{
    return $this->hasOne(\App\Models\AdminWorkSession::class, 'admin_id', 'uuid')
                ->whereDate('login_time', now()->toDateString())
                ->orderBy('login_time', 'desc');
}

    // في ملف: app/Models/Admin.php
 
    /**
     * ✅ إنهاء جلسة العمل الحالية - مُصحح
     */
    public function endWorkSession(): bool
    {
        $session = $this->activeWorkSession;
        
        if (!$session) {
            // لا توجد جلسة نشطة، لكن قد نحتاج لتحديث work_mode
            $this->update(['work_mode' => 'offline']);
            return false;
        }
        
        // ✅ إنهاء الجلسة (سيتم الحفظ في قاعدة البيانات)
        $ended = $session->endSession();
        
        if ($ended) {
            // ✅ تحديث بيانات المسؤول
            $this->update([
                'last_logout_at' => now(),
                'last_session_duration_minutes' => $session->duration_minutes,
                'work_mode' => 'offline',
            ]);
            
            // ✅ تحديث إجمالي ساعات الشهر
            $this->updateMonthlyRemoteHours();
            
            return true;
        }
        
        return false;
    }

    /**
     * ✅ تحديث إجمالي ساعات العمل عن بُعد لهذا الشهر
     */
    public function updateMonthlyRemoteHours(): void
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        $totalMinutes = \App\Models\AdminWorkSession::where('admin_id', $this->uuid)
            ->where('work_mode', 'remote')
            ->whereNotNull('logout_time')
            ->whereBetween('login_time', [$startOfMonth, $endOfMonth])
            ->sum('duration_minutes');
        
        $this->update([
            'monthly_remote_hours' => round(($totalMinutes ?? 0) / 60, 2),
        ]);
    } 
    /**
     * ✅ إحصائيات سريعة لجلسات العمل
     */
    public function getWorkSessionStats(string $period = 'month'): array
    {
        $dateRange = match($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
        
        $sessions = $this->workSessions()
            ->whereNotNull('logout_time')
            ->whereBetween('login_time', $dateRange)
            ->get();
        
        return [
            'total_sessions' => $sessions->count(),
            'remote_sessions' => $sessions->where('work_mode', 'remote')->count(),
            'office_sessions' => $sessions->where('work_mode', 'office')->count(),
            'total_minutes' => $sessions->sum('duration_minutes'),
            'total_hours' => round($sessions->sum('duration_minutes') / 60, 2),
            'average_session_minutes' => $sessions->count() > 0 
                ? round($sessions->avg('duration_minutes'), 0) 
                : 0,
        ];
    }
    // Relations
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'head_id', 'uuid');
    }

    public function createdDepartments(): HasMany
    {
        return $this->hasMany(Department::class, 'created_by', 'uuid');
    }

    public function staffRecords(): HasMany
    {
        return $this->hasMany(Staff::class, 'admin_id', 'uuid');
    }
// في app/Models/Admin.php - أضف هذه الدوال:

/**
 * ✅ التحقق من صلاحية مراجعة طلبات الإجازة (لمديري الأقسام)
 */
public function canReviewLeaveRequests(): bool
{
    return $this->hasPermission('review_leave_request');
}

/**
 * ✅ التحقق من صلاحية الموافقة النهائية (للموارد البشرية)
 */
public function canApproveLeaveRequests(): bool
{
    return $this->hasPermission('approve_leave_request');
}

/**
 * ✅ هل يمكن لهذا المدير مراجعة طلب إجازة معين؟
 */
public function canReviewLeaveRequest(LeaveRequest $leaveRequest): bool
{
    return $this->canReviewLeaveRequests() && 
           $leaveRequest->staff->department_id && 
           $leaveRequest->staff->department->head_id === $this->uuid;
}
    public function approvedLeaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class, 'approved_by', 'uuid');
    }

    public function approvedDeductions(): HasMany
    {
        return $this->hasMany(\App\Models\Payroll\SalaryDeduction::class, 'approved_by', 'uuid');
    }
    /**
     * التهيئة التلقائية للنموذج
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid()->toString();
            }
        });
    }
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    } 
    /**
     * Hashing for passwords
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * ✅ العلاقة مع إيصالات الدفع المرسلة بواسطة هذا المسؤول
     */
    public function sentReceipts()
    {
        return $this->hasMany(PaymentReceiptEmail::class, 'sent_by', 'uuid');
    }

    /**
     * ✅ العلاقة مع تذكيرات الدفع المرسلة بواسطة هذا المسؤول
     */
    public function sentReminders()
    {
        return $this->hasMany(PaymentReminder::class, 'sent_by', 'uuid');
    }

////////////////////////////////////////////////////////////////////////

    public function performance()
    {
        return $this->hasMany(SalesAgentDailyPerformance::class, 'agent_id', 'uuid');
    }

    /**
     * الحصول على أفضل أداء
     */
    public function getBestPerformanceAttribute()
    {
        return $this->performance()
            ->orderBy('conversion_rate', 'desc')
            ->orderBy('quality_score', 'desc')
            ->first();
    }

    /**
     * الحصول على متوسط الأداء
     */
    public function getAveragePerformanceAttribute()
    {
        return [
            'avg_conversion_rate' => $this->performance()->avg('conversion_rate'),
            'avg_quality_score' => $this->performance()->avg('quality_score'),
            'avg_successful_calls' => $this->performance()->avg('successful_calls'),
            'total_revenue' => $this->performance()->sum('revenue_generated'),
        ];
    }
    /**
     * فلترة المدراء حسب الدور (Role)
     */
    public function scopeWithRole($query, string $slug)
    {
        return $query->whereHas('roles', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    /**
     * علاقة: جميع الليدات المُعيَّنة لهذا الموظف.
     */
    public function assignedLeads()
    {
        return $this->hasMany(Lead::class, 'assigned_to', 'uuid');
    }


    /**
     * قواعد صعوبة كلمة المرور
     */
    public static function passwordRules()
    {
        return [
            'required',
            'string',
            'min:12',
            'regex:/[a-z]/',
            'regex:/[A-Z]/',
            'regex:/[0-9]/',
            'regex:/[@$!%*#?&]/',
        ];
    }
    
    /**
     * استخدام UUID كمعرف في الروابط
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    /**
     * الأدوار المرتبطة بالمدير
     */
    /**
     * الأدوار المرتبطة بالمدير
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,      // الموديل المرتبط
            'admin_role',     // اسم جدول الربط (Pivot Table)
            'admin_id',       // ✅ المفتاح الأجنبي للمدير في جدول الربط (كان يفترض تلقائياً admin_uuid)
            'role_id'         // ✅ المفتاح الأجنبي للدور في جدول الربط
        )
        ->withTimestamps()
        ->with('permissions');
    }
    

    /**
     * التحقق مما إذا كان المدير لديه دور معين
     */
    public function hasRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles->contains('slug', $role);
        }

        return $role->intersect($this->roles)->isNotEmpty();
    }
    // في App\Models\Admin

// App\Models\Admin

/**
 * تحديد عنوان البريد الإلكتروني الذي سيُستخدم لإرسال إشعارات البريد الخارجي.
 */
public function routeNotificationForMail($notification): string
{
    // إذا كان emailnotifi مملوءًا، استخدمه. وإلا استخدم email.
    return $this->emailnotifi ?: $this->email;
}

// في نهاية ملف Admin.php

// السكريبتات التي أنشأها
public function createdCallScripts()
{
    return $this->hasMany(CallScript::class, 'created_by', 'uuid');
}

// الجلسات التي ربطها بالسكريبتات
public function assignedCallScripts()
{
    return $this->belongsToMany(
        CallScript::class,
        'call_script_course_instance',
        'assigned_by',
        'call_script_id'
    );
}

// استخدامات السكريبت (كـ Sales Agent)
public function callScriptUsages()
{
    return $this->hasMany(CallScriptUsage::class, 'used_by', 'uuid');
}

    /**
     * التحقق مما إذا كان المدير لديه صلاحية معينة
     */
    public function hasPermission(string $slug): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        // إذا كانت الأدوار محملة مسبقًا → استخدم Collections (أسرع)
        if ($this->relationLoaded('roles')) {
            return $this->roles->flatMap->permissions->contains('slug', $slug);
        }

        // وإلا → استعلام قاعدة بيانات
        return $this->roles()
            ->whereHas('permissions', fn($q) => $q->where('slug', $slug))
            ->exists();
    }

    /**
     * تسجيل الدخول
     */
    public function recordLogin(string $ip)
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip
        ]);
        
        Log::info('Admin logged in', [
            'admin_id' => $this->id,
            'ip' => $ip
        ]);
    }

    /**
     * تعيين دور للمدير
     */
    public function assignRole($role, ?int $changedBy = null)
    {
        if (is_string($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        }

        Log::info('Role assigned to admin', [
            'admin_id' => $this->id,
            'role' => $role->slug,
            'assigned_by' => $changedBy
        ]);

        return $this->roles()->syncWithoutDetaching([$role->id]);
    }

    /**
     * إزالة دور من المدير
     */
    public function removeRole($role, ?int $changedBy = null)
    {
        if (is_string($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        }

        Log::warning('Role removed from admin', [
            'admin_id' => $this->id,
            'role' => $role->slug,
            'removed_by' => $changedBy
        ]);

        return $this->roles()->detach($role->id);
    }

    // العلاقات الأخرى
    public function assignedContacts()
    {
        return $this->hasMany(Contact::class, 'assigned_to');
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'author_id');
    }

    public function blogComments()
    {
        return $this->hasMany(BlogComment::class, 'author_id');
    }
     
    // الأقسام التي يرأسها هذا المدير
    public function headedDepartments()
    {
        return $this->hasMany(Department::class, 'head_id', 'uuid');
    }


    // الدورات التي أنشأها
    public function createdCourses()
    {
        return $this->hasMany(Course::class, 'created_by');
    }

    // مثيلات الدورات التي أنشأها
    public function createdCourseInstances()
    {
        return $this->hasMany(CourseInstance::class, 'created_by');
    }

    // التسجيلات التي أدخلها (مهم للـ CRM)
    public function createdEnrollments()
    {
        return $this->hasMany(Enrollment::class, 'created_by');
    }

    /**
     * المدير الذي أنشأ هذا الحساب
     */
    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    /**
     * الحسابات التي أنشأها هذا المدير
     */
    public function createdAdmins()
    {
        return $this->hasMany(Admin::class, 'created_by', 'uuid');
    }

    /**
     * رابط الملف الشخصي للموظف (إذا كان لديه حساب موظف)
     */  
    public function staffProfile(): HasOne
    {
        return $this->hasOne(Staff::class, 'admin_id', 'uuid');
    }

    /**
     * أذونات الحضور التي وافق عليها هذا المدير
     */
    public function approvedPermissions(): HasMany
    {
        return $this->hasMany(AttendancePermission::class, 'approved_by', 'uuid');
    }

    /**
     * تسجيلات العمل الإضافي التي وافق عليها هذا المدير
     */
    public function approvedOvertimeRecords(): HasMany
    {
        return $this->hasMany(OvertimeRecord::class, 'approved_by', 'uuid');
    }

    /**
     * سجلات الحضور (التغييرات)
     */
    public function attendanceLogs(): HasMany
    {
        return $this->hasMany(AttendanceLog::class, 'admin_id', 'uuid');
    }
    /**
     * المرفقات التي قام برفعها
     */
    public function uploadedAttachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'uploaded_by', 'uuid');
    }
 

    /**
     * البحث عن مدير بواسطة UUID
     */
    public static function findByUuid($uuid)
    {
        return static::where('uuid', $uuid)->first();
    }

    /**
     * الحصول على الرابط الآمن للبروفايل
     */
    public function getSafeProfileUrl()
    {
        return route('admin.profile.show', $this->uuid);
    }
    // في ملف app/Models/Admin.php
public function callRecords()
{
    return $this->hasMany(CallRecord::class, 'agent_id', 'uuid');
}

public function callReviews()
{
    return $this->hasMany(CallReview::class, 'reviewer_id', 'uuid');
}

public function callActivities()
{
    return $this->hasMany(CallActivity::class, 'admin_id', 'uuid');
}
public function reviewsGiven()
{
    return $this->hasMany(CallReview::class, 'reviewer_id', 'uuid');
}

    /**
     * التحقق من صلاحية التعديل على مدير آخر
     */
    public function canModifyAdmin(Admin $otherAdmin): bool
    {
        // لا يمكن لأحد تعديل السوبر أدمن (إلا هو نفسه)
        if ($otherAdmin->is_super_admin && $this->id !== $otherAdmin->id) {
            return false;
        }

        // السوبر أدمن يمكنه تعديل الجميع
        if ($this->is_super_admin) {
            return true;
        }

        // لا يمكن تعديل المدير الذي أنشأك (منع التسلسل العكسي)
        if ($otherAdmin->id === $this->created_by) {
            return false;
        }

        // المدير الذي أنشأك يمكنه تعديل حسابك (إذا أعطيته الصلاحية)
        if ($this->created_by === $otherAdmin->id) {
            return $otherAdmin->hasPermission('edit_admin');
        }

        // المديرون العاديون يمكنهم تعديل المديرين الأدنى (الذين أنشؤوهم فقط)
        if ($otherAdmin->created_by === $this->id) {
            return $this->hasPermission('edit_admin');
        }

        return false;
    }
    
    /**
     * التحقق من صلاحية عرض ملف مدير آخر
     */
    public function canViewAdminProfile(Admin $otherAdmin): bool
    {
        if ($this->id === $otherAdmin->id) {
            return true;
        }
        
        if ($this->is_super_admin) {
            return true;
        }
        
        return $this->hasPermission('view_admin_profiles');
    }
    
    /**
     * إحصائيات شخصية وآمنة للمدير
     */
    public function getAdminStats(): array
    {
        $key = "admin_stats_{$this->id}";
        
        return cache()->remember($key, now()->addMinutes(10), function () {
            $stats = [
                'total_contacts' => 0,
                'assigned_contacts' => 0,
                'pending_contacts' => 0,
            ];

            if ($this->hasPermission('view_messages')) {
                $stats['total_contacts'] = \App\Models\Contact::count();
            }

            if ($this->hasPermission('view_assigned_messages')) {
                $stats['assigned_contacts'] = \App\Models\Contact::where('assigned_to', $this->id)->count();
                $stats['pending_contacts'] = \App\Models\Contact::where('assigned_to', $this->id)
                    ->where('status', 'pending')
                    ->count();
            }

            return $stats;
        });
    }
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return asset('dist/img/profile.jpg');
    }

    /**
     * الحصول على الأدوار والصلاحيات للمدير
     */
    public function getRolesAndPermissions()
    {
        return [
            'roles' => $this->roles,
            'permissions' => $this->roles->flatMap->permissions->unique('id')
        ];
    }   
    /**
     * علاقة polymorphic للإشعارات
     */
    public function notifications()
    {
        return $this->morphMany(\Illuminate\Notifications\DatabaseNotification::class, 'notifiable')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * الحصول على الإشعارات غير المقروءة
     */
    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }
    // ✅ إضافة العلاقات العكسية مع LeadPaymentPolicy
    public function createdLeadPaymentPolicies(): HasMany
    {
        return $this->hasMany(LeadPaymentPolicy::class, 'agent_id', 'uuid');
    }

    public function reviewedLeadPaymentPolicies(): HasMany
    {
        return $this->hasMany(LeadPaymentPolicy::class, 'reviewed_by', 'uuid');
    }
// في App\Models\Admin

public function assignedCourseInstances()
{
    return $this->belongsToMany(
        App\Models\CourseInstance::class, 
        'course_instance_agents', 
        'agent_id', 
        'course_instance_id'
    )->withPivot('assigned_at', 'is_active')
     ->wherePivot('is_active', true);
}

// دالة مساعدة للتحقق هل يتابع كورس معين؟
public function isAssignedToCourse($courseInstanceId)
{
    return $this->assignedCourseInstances()->where('course_instances.id', $courseInstanceId)->exists();
}

    // ✅ إحصائيات سياسات الدفع للـ Admin
    public function getCreatedPaymentPoliciesCountAttribute(): int
    {
        return $this->createdLeadPaymentPolicies()->count();
    }

    public function getReviewedPaymentPoliciesCountAttribute(): int
    {
        return $this->reviewedLeadPaymentPolicies()->count();
    }

    public function getApprovedPaymentPoliciesCountAttribute(): int
    {
        return $this->reviewedLeadPaymentPolicies()
            ->where('status', 'approved')
            ->count();
    }

    public function getRejectedPaymentPoliciesCountAttribute(): int
    {
        return $this->reviewedLeadPaymentPolicies()
            ->where('status', 'rejected')
            ->count();
    }
    // في app/Models/Admin.php - أضف هذه الدوال

/**
 * ✅ هل يمكن لهذا المدير إنشاء مكافأة لموظف معين؟
 */
public function canCreateBonusForStaff(Staff $staff): bool
{
    if ($this->is_super_admin) {
        return true;
    }
    
    // إذا كان يدير قسم الموظف
    if ($staff->department_id && $this->departments()->where('id', $staff->department_id)->exists()) {
        return true;
    }
    
    // إذا كان الموظف مرتبطاً به مباشرة
    if ($staff->admin_id === $this->uuid) {
        return true;
    }
    
    return false;
}

/**
 * ✅ جلب الموظفين الذين يمكن لهذا المدير إدارة مكافآتهم
 */
public function getManageableStaff()
{
    if ($this->is_super_admin || $this->hasPermission('approve_salary_bonuses')) {
        return Staff::active()->orderBy('first_name')->get();
    }
    
    return Staff::active()
        ->where(function ($q) {
            // موظفو الأقسام التي يديرها
            $q->whereHas('department', function ($dept) {
                $dept->where('head_id', $this->uuid);
            })
            // أو الموظفين المرتبطين به مباشرة
            ->orWhere('admin_id', $this->uuid);
        })
        ->orderBy('first_name')
        ->get();
}
}