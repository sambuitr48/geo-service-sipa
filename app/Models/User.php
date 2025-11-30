<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // NO usa base de datos
    public $timestamps = false;

    protected $fillable = [
        'id',
        'email',
        'role'
    ];
}
