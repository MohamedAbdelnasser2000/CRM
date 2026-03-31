<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class NotificationLog extends Model
{
    use SoftDeletes;

    protected $table = 'notification_logs';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'recipient_type',
        'recipient_id',
        'type',
        'channel',
        'related_type',
        'related_id',
        'content',
        'sent_at',
        'status',
        'error_message',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid()->toString();
            }
        });
    }

    // علاقة Polymorphic للمستلم
    public function recipient(): MorphTo
    {
        return $this->morphTo();
    }

    // علاقة Polymorphic للنموذج المرتبط
    public function related(): MorphTo
    {
        return $this->morphTo();
    }
}