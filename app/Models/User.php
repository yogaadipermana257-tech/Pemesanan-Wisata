<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_users';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'password', 'alamat', 'role'];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];
}
