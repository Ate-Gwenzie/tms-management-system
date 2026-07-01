<?php

namespace App\Models;

// CRUCIAL: Make sure this exact import string is used at the top
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// CHANGED: Your class MUST extend Authenticatable, not standard Model
class User extends Authenticatable 
{
    protected $primaryKey = 'user_id';
    public $timestamps = false; 

    protected $fillable = [
        'role_id', 
        'first_name', 
        'last_name', 
        'email', 
        'password_hash', 
        'phone', 
        'is_active'
    ];

    protected $hidden = ['password_hash']; 

    /**
     * Overriding this tells Laravel to look at 'password_hash' instead of 'password'
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'client_id', 'user_id');
    }
}