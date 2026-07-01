<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'description', 'price', 'duration_minutes'];
    
    // Связь со специалистами
    public function specialists()
    {
        return $this->belongsToMany(Specialist::class, 'service_specialist');
    }
}