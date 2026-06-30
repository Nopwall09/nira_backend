<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassengerLog extends Model
{
    use HasFactory;
    
    
    public $timestamps = false;
    
    protected $fillable = [
        'log_id',
        'driver_id',
        'fleet_id',
        'date',
        'count',
        'type',
        'school_mode', // now will be depart/return
        'school_id',
        'last_synced_at',
        'location_lat',
        'location_long',
        'location_name',
    ];
    
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
    
    public function fleet(): BelongsTo
    {
        return $this->belongsTo(Fleet::class);
    }
    
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
    
    
}
