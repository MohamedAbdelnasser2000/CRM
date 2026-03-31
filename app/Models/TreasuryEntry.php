<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreasuryEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'treasury_id',
        'amount',
        'entry_type',      // incoming / outgoing
        'reference_type',  // للمorph relations
        'reference_id',
        'entry_date',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'datetime',
    ];

    // علاقة مع الخزنة
    public function treasury(): BelongsTo
    {
        return $this->belongsTo(Treasury::class, 'treasury_id', 'id');
    }

    // علاقة مع من أنشأ القيد
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }
}