<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admins'; // atau nama tabel sesuai database kamu

    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
