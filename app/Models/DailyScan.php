<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyScan extends Model
{
    use HasFactory;
    
    
    public $timestamps = false;
    
    protected $fillable = [
    'student_id',
    'driver_id',
    'scanned_at',
    ];
    
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
    
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
    
    
}
