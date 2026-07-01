<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalonInfo extends Model
{
    use HasFactory;
    
    protected $table = 'salon_info';
    protected $fillable = ['address', 'phone', 'email', 'work_hours', 'about'];
}