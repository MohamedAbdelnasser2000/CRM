<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $table = 'rooms';

    protected $fillable = [
        'name', 'code', 'capacity', 'description', 'is_active'
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'capacity' => 'integer', // ← إضافة هذا
    ];
    public function courseInstances(): HasMany
    {
        return $this->hasMany(CourseInstance::class);
    }

    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('code', 'like', "%{$search}%");
    }

    public function scopeAvailable($query, $start, $end)
    {
        return $query->whereDoesntHave('lectures', function ($q) use ($start, $end) {
            $q->where(function ($q2) use ($start, $end) {
                $q2->whereBetween('start_time', [$start, $end])
                   ->orWhereBetween('end_time', [$start, $end])
                   ->orWhere(function ($q3) use ($start, $end) {
                       $q3->where('start_time', '<=', $start)
                           ->where('end_time', '>=', $end);
                   });
            });
        });
    }
}