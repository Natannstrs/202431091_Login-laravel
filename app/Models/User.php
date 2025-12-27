<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users'; // Nama tabel di MySQL tadi
    protected $fillable = ['username', 'password', 'role'];
    public $timestamps = false; // Karena di SQL kita pakai created_at manual
}