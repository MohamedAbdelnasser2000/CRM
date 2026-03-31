<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialDocument extends Model
{
    protected $fillable = [
        'assessment_id', 'document_type', 'file_path', 'file_name', 'mime_type', 'size'
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    public function assessment()
    {
        return $this->belongsTo(FinancialAssessment::class, 'assessment_id', 'id');
    }
}