<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fleet extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
    'plate_number',
    'fleet_name',
    'type',
    ];
    
    
}
