<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Route extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
    'driver_id',
    'fleet_id',
    'student_id',
    ];
    
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
    
    public function fleet(): BelongsTo
    {
        return $this->belongsTo(Fleet::class);
    }
    
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
    
    
}
