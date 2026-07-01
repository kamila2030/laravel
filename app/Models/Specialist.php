<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialist extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 
        'specialization', 
        'photo_url', 
        'experience_years', 
        'bio', 
        'achievements', 
        'is_top'
    ];
    
    protected $casts = [
        'achievements' => 'array',
        'is_top' => 'boolean'
    ];
    
    // Связь с услугами (многие ко многим)
    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_specialist');
    }
    
    // Связь с записями
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}