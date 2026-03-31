<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminWorkSession extends Model
{
    use SoftDeletes;

    protected $table = 'admin_work_sessions';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'admin_id', 'login_time', 'logout_time',
        'duration_minutes', 'ip_address', 'user_agent',
        'device_name', 'work_mode', 'notes', 'created_by',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'logout_time' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            $model->login_time = $model->login_time ?? now();
        });
        
        // ✅ منع تغيير login_time بعد الإنشاء
        static::updating(function ($model) {
            if ($model->isDirty('login_time') && $model->getOriginal('login_time')) {
                $model->login_time = $model->getOriginal('login_time');
                Log::warning('Prevented login_time change', [
                    'session_id' => $model->id,
                    'original' => $model->getOriginal('login_time'),
                    'attempted' => $model->login_time,
                ]);
            }
        });
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 العلاقات
    // ═══════════════════════════════════════════════════════════

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'uuid');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 Scopes
    // ═══════════════════════════════════════════════════════════

    public function scopeActive($query)
    {
        return $query->whereNull('logout_time');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('logout_time');
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('login_time', [$startDate, $endDate]);
    }

    public function scopeRemote($query)
    {
        return $query->where('work_mode', 'remote');
    }

    public function scopeOffice($query)
    {
        return $query->where('work_mode', 'office');
    }

    // ═══════════════════════════════════════════════════════════
    // 🔹 دوال مساعدة - مُصححة نهائياً
    // ═══════════════════════════════════════════════════════════

    /**
     * ✅ حساب مدة الجلسة بالدقائق
     */
    public function calculateDuration(): int
    {
        if (!$this->logout_time || !$this->login_time) {
            return 0;
        }
        
        $login = Carbon::parse($this->login_time);
        $logout = Carbon::parse($this->logout_time);
        
        if ($logout->lt($login)) {
            return 0;
        }
        
        return max(0, $login->diffInMinutes($logout));
    }

    /**
     * ✅ إنهاء الجلسة وحساب المدة - باستخدام Query Builder لتجنب مشاكل النموذج
     */
    public function endSession(): bool
    {
        if ($this->logout_time) {
            return true;
        }
        
        if (!$this->login_time) {
            Log::error('Cannot end session: login_time is null', ['session_id' => $this->id]);
            return false;
        }
        
        // حفظ وقت الدخول الأصلي
        $originalLoginTime = clone $this->login_time;
        
        $login = Carbon::parse($originalLoginTime);
        $logout = now();
        
        if ($logout->lt($login)) {
            Log::warning('Logout time is before login time', [
                'session_id' => $this->id,
                'login_time' => $login,
                'logout_time' => $logout,
            ]);
            return false;
        }
        
        $duration = $login->diffInMinutes($logout);
        
        // ✅ التحديث باستخدام Query Builder (أكثر أماناً)
        $updated = DB::table($this->getTable())
            ->where('id', $this->id)
            ->update([
                'logout_time' => $logout,
                'duration_minutes' => max(0, $duration),
                'updated_at' => now(),
            ]);
        
        if ($updated) {
            // تحديث خصائص النموذج يدوياً
            $this->logout_time = $logout;
            $this->duration_minutes = max(0, $duration);
            
            Log::info('Session ended successfully', [
                'session_id' => $this->id,
                'login_time' => $originalLoginTime,
                'logout_time' => $logout,
                'duration_minutes' => max(0, $duration),
            ]);
        }
        
        return $updated > 0;
    }

    /**
     * ✅ تنسيق المدة كنص
     */
    public function getFormattedDurationAttribute(): string
    {
        $minutes = $this->duration_minutes ?? 0;
        
        if ($minutes < 60) {
            return "{$minutes}د";
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        return "{$hours}س" . ($remainingMinutes > 0 ? " {$remainingMinutes}د" : "");
    }

    /**
     * ✅ إجمالي ساعات العمل عن بُعد
     */
    public static function getTotalRemoteHours(string $adminUuid, string $startDate, string $endDate): float
    {
        $totalMinutes = self::where('admin_id', $adminUuid)
            ->where('work_mode', 'remote')
            ->whereNotNull('logout_time')
            ->whereBetween('login_time', [$startDate, $endDate])
            ->sum('duration_minutes');
        
        return round(($totalMinutes ?? 0) / 60, 2);
    }
}