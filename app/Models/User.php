<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    
    
    protected $fillable = [
    'name',
    'username',
    'password',
    'role',
    ];
    
    protected $hidden = [
    'password',
    'remember_token',
    ];
    
    protected function casts(): array
    {
        return [
        'password' => 'hashed',
        ];
    }

    /**
     * Find the user instance for the given username.
     *
     * @param  string  $username
     * @return \App\Models\User|null
     */
    public function findForPassport($username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Find the user instance for the given username.
     *
     * @param  string  $username
     * @return \App\Models\User|null
     */
    public function findForAuth($username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Get the value of the username field.
     *
     * @return string
     */
    public function getAuthUsername()
    {
        return $this->username;
    }
    
    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}
