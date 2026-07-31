<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Campos que se pueden llenar masivamente
     */
    protected $fillable = [

        'name',

        'email',

        'phone',

        'department',

        'city',

        'address',

        'photo',

        'verification_code',

        'is_verified',

        'password',

    ];

    /**
     * Campos ocultos
     */
    protected $hidden = [

        'password',

        'remember_token',

        'verification_code',

    ];

    /**
     * Conversión de tipos
     */
    protected function casts(): array
    {
        return [

            'email_verified_at' => 'datetime',

            'password' => 'hashed',

            'is_verified' => 'boolean',

        ];
    }
}