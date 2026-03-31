<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin;

class OurServices extends Model
{  
    use HasFactory;
    
    protected $fillable = [ 
        'services_number',
        'services_titleAR',
        'services_titleEN',
        'services_descriptionAR',
        'services_descriptionEN',
        'icon',
        'created_by'
    ];

    protected $casts = [
        'services_number' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public static function getAllServices()
    {
        return self::orderBy('services_number')->get();
    } 
    
    public function getTitleAttribute()
    {
        return app()->getLocale() === 'ar' 
            ? $this->services_titleAR 
            : $this->services_titleEN;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' 
            ? $this->services_descriptionAR 
            : $this->services_descriptionEN;
    }
}