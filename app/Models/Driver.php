<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Driver extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
    'user_id',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Driver $driver) {
            // Delete the related user when a driver is deleted.
            // Use a query on the User model to avoid triggering recursive Eloquent events
            // that could result from DB-level cascade rules.
            if ($driver->user_id) {
                \App\Models\User::where('id', $driver->user_id)->delete();
            }
        });
    }
    
    
}
