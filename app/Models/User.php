<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // app/Models/User.php
protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'active',
];


    protected $hidden = [
        'password','remember_token'
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }
}
