<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialAssessment extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'lead_id', 'status', 'notes', 'reviewed_by'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id', 'id');
    }

    public function documents()
    {
        return $this->hasMany(FinancialDocument::class, 'assessment_id', 'id');
    }

    public function reviewer()
    {
        return $this->belongsTo(Admin::class, 'reviewed_by', 'uuid');
    }
}