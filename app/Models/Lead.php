<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;


use App\Models\Student;
use App\Models\LeadSource; 
use Illuminate\Support\Facades\DB;

class Lead extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'referral_code',           // ← من الـ migration الثاني
        'full_name',
        'email',
        'phone',
        'university',
        'faculty',
        'academic_year',
        'major',                   // ← من الـ migration الثاني
        'preferred_course_id',
        'preferred_instance_id',
        'lead_source_id',
        'source',
        'notes',
        'status',
        'is_active',
        'assigned_to',
        'created_by',
        'referred_by',             // ← من الـ migration الثاني
        'referral_level',          // ← من الـ migration الثاني
        'tree_data',               // ← من الـ migration الثاني
        'direct_referrals_count',  // ← من الـ migration الثاني
        'total_referrals_count',   // ← من الـ migration الثاني
        'first_referral_at',       // ← من الـ migration الثاني
        'next_script_id',         // ← من الـ migration الثاني
        
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'source' => 'array',
        'tree_data' => 'array',
        'first_referral_at' => 'datetime',
        'referral_level' => 'integer',
        'direct_referrals_count' => 'integer',
        'total_referrals_count' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            
            // توليد كود إحالة فريد
            if (empty($model->referral_code)) {
                $model->referral_code = static::generateReferralCode();
            }
        });
    }
// في نفس الملف

/**
 * العلاقة مع السكريبت القادم
 */
// ... باقي الكود ...

// ✅ العلاقة الصحيحة (تبقى كما هي)
public function nextScript()
{
    return $this->belongsTo(CallScript::class, 'next_script_id', 'id');
}

// ✅ علاقة تاريخ السكريبتات (تبقى كما هي)
public function scriptHistory()
{
    return $this->hasMany(LeadScriptHistory::class, 'lead_id', 'id')
                ->orderBy('assigned_at', 'desc');
}

// ✅ السكريبت المخصص الحالي (تبقى كما هي)
public function currentAssignedScript()
{
    return $this->hasOne(LeadScriptHistory::class, 'lead_id', 'id')
                ->where('status', 'assigned')
                ->orderBy('assigned_at', 'desc');
}
  
/**
 * ✅ تحويل الليد إلى طالب مع تحديث payer_type في السجلات المالية
 * تضمن أن جميع المدفوعات المستقبلية تستخدم Student بدلاً من Lead
 */
public function convertToStudent(array $extraData = []): ?\App\Models\Student
{
    return \Illuminate\Support\Facades\DB::transaction(function () use ($extraData) {
        // إنشاء الطالب
        $student = \App\Models\Student::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'lead_id' => $this->id,
            'university' => $this->university ?? $extraData['university'] ?? null,
            'faculty' => $this->faculty ?? $extraData['faculty'] ?? null,
            'academic_year' => $this->academic_year ?? $extraData['academic_year'] ?? null,
            'student_id_number' => $extraData['student_id_number'] ?? null,
            'is_active' => true,
        ]);

        // ✅ تحديث السجلات المالية: تحويل payer_type من Lead إلى Student
        \App\Models\TransferredFund::where('payer_id', $this->id)
            ->where('payer_type', self::class)
            ->update([
                'payer_id' => $student->id,
                'payer_type' => \App\Models\Student::class,
            ]);

        // تحديث حالة الليد
        $this->update(['status' => 'converted', 'is_active' => false]);

        return $student;
    });
}


 
    ///////////////////////////////////////////////////////////////////////////
    /**
     * تحديث أداء الوكيل عند تحويل الليد
     */
    public function markAsConverted($revenue = 0)
    {
        $this->update(['status' => 'converted']);

        // تحديث أداء الوكيل
        $lastCall = CallRecord::where('lead_id', $this->id)
            ->where('status', 'completed')
            ->latest('ended_at')
            ->first();

        if ($lastCall) {
            $agentId = $lastCall->agent_id;
            $performanceDate = $lastCall->ended_at->format('Y-m-d');

            $performance = SalesAgentDailyPerformance::where('agent_id', $agentId)
                ->where('performance_date', $performanceDate)
                ->first();

            if ($performance) {
                $performance->increment('converted_leads');
                $performance->increment('revenue_generated', $revenue);
                $performance->updateConversionRate();
            }
        }
    }
    public static function generateReferralCode()
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (static::where('referral_code', $code)->exists());
        
        return $code;
    }

    // ==================== RELATIONSHIPS ====================

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_to', 'uuid');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_to', 'uuid');
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'referred_by', 'id');
    }

    public function directReferrals(): HasMany
    {
        return $this->hasMany(Lead::class, 'referred_by', 'id');
    }

    public function preferredCourse(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'preferred_course_id', 'id');
    }

    public function preferredInstance(): BelongsTo
    {
        return $this->belongsTo(CourseInstance::class, 'preferred_instance_id', 'id');
    }

    public function leadSource(): BelongsTo
    {
        return $this->belongsTo(LeadSource::class);
    }

    // في ملف Lead.php
 
// الحصول على جميع السكريبتات المستخدمة مع هذا الليد
public function getUsedScriptsAttribute()
{
    return $this->scriptHistory()
                ->where('status', 'used')
                ->with('script')
                ->get();
}
 
 
/**
 * Accessor للحصول على ID السكريبت القادم
 */
public function getNextScriptIdAttribute()
{
    return $this->currentAssignedScript?->script_id;
} 
public function getAssignedScriptIdAttribute()
{
    return $this->currentAssignedScript?->script_id;
}

// ✅ 3. أضف هذا الـ Accessor الجديد (اختياري لكن مفيد)
public function getAssignedScriptAttribute()
{
    return $this->currentAssignedScript?->script;
}
/**
 * تعيين سكريبت جديد للمكالمة القادمة
 */
public function assignNextScript($scriptId, $assignedBy = null, $notes = null, $assignmentType = 'manager_assigned')
{
    // إلغاء السكريبتات السابقة التي لم تُستخدم بعد
    $this->scriptHistory()
         ->where('status', 'assigned')
         ->update(['status' => 'overridden', 'skipped_at' => now()]);
    
    // إنشاء تسجيل جديد
    return LeadScriptHistory::create([
        'lead_id' => $this->id,
        'script_id' => $scriptId,
        'assigned_by' => $assignedBy ?? auth()->id(),
        'assignment_type' => $assignmentType,
        'status' => 'assigned',
        'assignment_notes' => $notes,
        'assigned_at' => now(),
    ]);
}

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }


    public function callRecords(): HasMany
    {
        return $this->hasMany(CallRecord::class, 'lead_id');
    }

    public function callActivities(): HasMany
    {
        return $this->hasMany(CallActivity::class, 'lead_id');
    }

    public function lastCallRecord()
    {
        return $this->hasOne(CallRecord::class, 'lead_id')->latestOfMany();
    }

    public function pendingActivities(): HasMany
    {
        return $this->hasMany(CallActivity::class, 'lead_id')
            ->where('status', 'pending')
            ->where('scheduled_at', '>=', now());
    }

    public function overdueActivities(): HasMany
    {
        return $this->hasMany(CallActivity::class, 'lead_id')
            ->where('status', 'pending')
            ->where('scheduled_at', '<', now());
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAssignedTo($query, $adminUuid)
    {
        return $query->where('assigned_to', $adminUuid);
    }

    public function scopeBySource($query, $sourceId)
    {
        return $query->where('lead_source_id', $sourceId);
    }

    public function scopeReferred($query)
    {
        return $query->whereNotNull('referred_by');
    }

    // ==================== ACCESSORS ====================

    public function getDirectReferralsCountAttribute()
    {
        return $this->direct_referrals_count ?? $this->directReferrals()->count();
    }

    public function getTotalReferralsCountAttribute()
    {
        return $this->total_referrals_count ?? $this->getAllReferrals()->count();
    }

    public function getIsReferredAttribute()
    {
        return $this->referred_by !== null;
    }

    public function getIsReferrerAttribute()
    {
        return $this->direct_referrals_count > 0;
    }

    public function getReferralLevelLabelAttribute()
    {
        $labels = [
            0 => __('Direct Lead'),
            1 => __('Level 1 Referral'),
            2 => __('Level 2 Referral'),
            3 => __('Level 3 Referral'),
            4 => __('Level 4 Referral'),
            5 => __('Level 5+ Referral'),
        ];
        return $labels[$this->referral_level] ?? __('Level :level', ['level' => $this->referral_level]);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'new' => '<span class="badge bg-info">New</span>',
            'assigned' => '<span class="badge bg-primary">Assigned</span>',
            'confirmed' => '<span class="badge bg-success">Confirmed</span>',
            'interested' => '<span class="badge bg-warning">Interested</span>',
            'maybe' => '<span class="badge bg-secondary">Maybe</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'no_answer' => '<span class="badge bg-secondary">No Answer</span>',
            'vip' => '<span class="badge bg-purple">VIP</span>',
            'contacted' => '<span class="badge bg-info">Contacted</span>',
            'converted' => '<span class="badge bg-success">Converted</span>',
            'Un-Assigned' => '<span class="badge bg-secondary">Un-Assigned</span>',
        ];
        return $badges[$this->status] ?? '<span class="badge bg-light">Unknown</span>';
    }

    // ==================== METHODS ====================

    public function getAllReferrals()
    {
        $referrals = collect();
        $queue = collect([$this]);
        
        while ($queue->count() > 0) {
            $current = $queue->shift();
            $direct = $current->directReferrals()->get();
            
            foreach ($direct as $referral) {
                $referrals->push($referral);
                $queue->push($referral);
            }
        }
        
        return $referrals;
    }

    public function buildReferralTree()
    {
        $tree = [
            'id' => $this->id,
            'name' => $this->full_name,
            'referral_code' => $this->referral_code,
            'level' => 0,
            'direct_referrals' => [],
            'total_referrals' => 0,
        ];

        $directReferrals = $this->directReferrals()->with('directReferrals')->get();
        $tree['total_referrals'] = $directReferrals->count();

        foreach ($directReferrals as $referral) {
            $tree['direct_referrals'][] = [
                'id' => $referral->id,
                'name' => $referral->full_name,
                'referral_code' => $referral->referral_code,
                'level' => 1,
                'sub_referrals' => $referral->directReferrals()->count(),
            ];
        }

        return $tree;
    }

    public function updateReferralStats()
    {
        $directCount = $this->directReferrals()->count();
        $totalCount = $this->getAllReferrals()->count();

        $this->update([
            'direct_referrals_count' => $directCount,
            'total_referrals_count' => $totalCount,
        ]);
    }

    public function addReferral($newLead)
    {
        if ($newLead instanceof Lead) {
            $newLead->update([
                'referred_by' => $this->id,
                'referral_level' => $this->referral_level + 1,
                'first_referral_at' => $this->first_referral_at ?? now(),
            ]);

            $this->updateReferralStats();
            $this->referrer?->updateReferralStats();

            return true;
        }

        return false;
    }

    public function getReferralPath()
    {
        $path = [];
        $current = $this;

        while ($current->referred_by) {
            $referrer = Lead::find($current->referred_by);
            if (!$referrer) {
                break;
            }
            $path[] = [
                'id' => $referrer->id,
                'name' => $referrer->full_name,
                'referral_code' => $referrer->referral_code,
                'level' => $current->referral_level,
            ];
            $current = $referrer;
        }

        return array_reverse($path);
    }

    public function canRefer()
    {
        return $this->status !== 'rejected' && $this->is_active;
    }

    public function getDisplayReferralCodeAttribute()
    {
        return $this->referral_code 
            ? strtoupper(substr($this->referral_code, 0, 3)) . '-' . strtoupper(substr($this->referral_code, 3))
            : __('N/A');
    }
    /**
     * العلاقة مع الطالب (إذا تم تحويل الليد)
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'lead_id', 'id');
    }

    /**
     * التحقق مما إذا تم تحويل الليد إلى طالب
     */
    public function getIsConvertedToStudentAttribute()
    {
        return $this->student()->exists();
    }
 

    /**
     * تحويل الليد إلى طالب
     */ 
    public function getStatusLabelAttribute(): string
    {
        $status = $this->status;
        
        // ✅ تحويل الحالة لأحرف صغيرة ومعالجة الشرطات لضمان التطابق
        $statusKey = strtolower(str_replace('-', '', $status)); // يحول 'Un-Assigned' إلى 'unassigned'
        
        $badges = [
            'new' => ['class' => 'bg-primary', 'label' => __('New')],
            'contacted' => ['class' => 'bg-warning text-dark', 'label' => __('Contacted')],
            'qualified' => ['class' => 'bg-success', 'label' => __('Qualified')],
            'converted' => ['class' => 'bg-info', 'label' => __('Converted')],
            'lost' => ['class' => 'bg-danger', 'label' => __('Lost')],
            // ✅ إضافة حالة Assigned الجديدة
            'assigned' => ['class' => 'bg-info text-white', 'label' => __('Assigned')],
            'unassigned' => ['class' => 'bg-secondary', 'label' => __('Unassigned')],
        ];
        
        // الحصول على بيانات الـ Badge أو استخدام قيمة افتراضية
        $badge = $badges[$statusKey] ?? ['class' => 'bg-secondary', 'label' => __('Unknown')];
        
        return sprintf(
            '<span class="badge %s rounded-pill px-3 py-2">%s</span>',
            $badge['class'],
            $badge['label']
        );
    }

    // في ملف App/Models/Lead.php
 
 


// في ملف: App/Models/Lead.php
// ... داخل كلاس Lead ...

/**
 * ✅ دالة مخصصة للتحويل بواسطة Sales Manager (تستخدم للتحويل الجماعي والفردي)
 * تضمن تطبيق نفس المنطق في جميع الحالات
 */
 // في App/Models/Lead.php

public function convertToStudentbysalesmanger()
{
    $traceId = uniqid('model_trace_');
    \Log::info("[MODEL:$traceId] Starting convertToStudentbysalesmanger", [
        'lead_id' => $this->id,
        'lead_status' => $this->status
    ]);

    return DB::transaction(function () use ($traceId) {
        \Log::info("[MODEL:$traceId] Inside transaction");
        
        // 1. توليد الرقم
        \Log::info("[MODEL:$traceId] Generating student ID");
        $studentIdNumber = $this->generateUniqueStudentId();
        
        // 2. إنشاء الطالب
        \Log::info("[MODEL:$traceId] Creating Student", ['student_id_number' => $studentIdNumber]);
        $student = Student::create([
            'id' => (string) Str::uuid(),
            'lead_id' => $this->id,
            'university' => $this->university,
            'faculty' => $this->faculty,
            'academic_year' => $this->academic_year,
            'student_id_number' => $studentIdNumber,
            'is_active' => 1,
        ]);
        \Log::info("[MODEL:$traceId] Student created", ['student_id' => $student->id]);

        // 3. تحديث الليد
        \Log::info("[MODEL:$traceId] Updating Lead");
        $this->update([
            'status' => 'converted',
            'is_active' => false,
        ]);
        \Log::info("[MODEL:$traceId] Lead updated");

        // 4. زيادة العداد
        if ($this->lead_source_id) {
            \Log::info("[MODEL:$traceId] Incrementing LeadSource");
            LeadSource::where('id', $this->lead_source_id)->increment('converted_count', 1);
            \Log::info("[MODEL:$traceId] LeadSource incremented");
        }

        \Log::emergency("[MODEL:$traceId] ✅ Transaction completed successfully");
        return $student;
    });
}

/**
 * ✅ دالة مساعدة لتوليد رقم طالب فريد (6 خانات)
 */
private function generateUniqueStudentId($length = 6)
{
    do {
        $studentIdNumber = str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    } while (Student::where('student_id_number', $studentIdNumber)->exists());
    
    return $studentIdNumber;
}
    // ✅ العلاقات المالية الموجودة
    public function financialAssessment(): HasOne
    {
        return $this->hasOne(FinancialAssessment::class, 'lead_id', 'id');
    }

    public function scholarshipApplications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class, 'lead_id', 'id');
    }

    // ✅ إضافة العلاقة العكسية مع LeadPaymentPolicy
    public function leadPaymentPolicies(): HasMany
    {
        return $this->hasMany(LeadPaymentPolicy::class, 'lead_id', 'id');
    }

    // ✅ Scopes
    public function scopeWithPendingPaymentPolicies($query)
    {
        return $query->whereHas('leadPaymentPolicies', fn($q) => $q->where('status', 'pending_admin_review'));
    }

    public function scopeWithApprovedPaymentPolicies($query)
    {
        return $query->whereHas('leadPaymentPolicies', fn($q) => $q->where('status', 'approved'));
    }

    // ✅ Helper Methods
    public function getLatestPaymentPolicyAttribute()
    {
        return $this->leadPaymentPolicies()->latest()->first();
    }

    public function hasPendingPaymentPolicy(): bool
    {
        return $this->leadPaymentPolicies()
            ->where('status', 'pending_admin_review')
            ->exists();
    }

    public function hasApprovedPaymentPolicy(): bool
    {
        return $this->leadPaymentPolicies()
            ->where('status', 'approved')
            ->exists();
    }
}