<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'log_name',
        'description',
        'subject_id',
        'subject_type',
        'causer_id',
        'causer_type',
        'properties',
    ];

    protected $casts = [
        'properties' => 'array',
        'subject_id' => 'string',
        'causer_id' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function causer()
    {
        return $this->belongsTo(Admin::class, 'causer_id', 'uuid');
    }

    public function subject()
    {
        return $this->morphTo();
    }
}