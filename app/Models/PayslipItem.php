<?php
// app/Models/Payroll/PayslipItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, MorphTo}; // ✅ الاستيراد الصحيح

class PayslipItem extends Model
{
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'payslip_id', 'item_name', 'type', 'category',
        'amount', 'description', 'reference_id', 'reference_type'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
  public function reference(): MorphTo
{
    return $this->morphTo('reference');
}

public function payslip(): BelongsTo
{
    return $this->belongsTo(Payslip::class, 'payslip_id', 'id');
}  
    public function scopeEarnings($query)
    {
        return $query->where('type', 'earning');
    }

    public function scopeDeductions($query)
    {
        return $query->where('type', 'deduction');
    }
}