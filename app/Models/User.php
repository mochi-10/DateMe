<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Events\Registered;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $fillable = [
        'fullname',
        'email',
        'password',
        'phone',
        'gender',
        'status',
        'date_of_birth',
        'city',
        'country',
        
        'email_verified_at',
        'remember_token',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
    ];
}
