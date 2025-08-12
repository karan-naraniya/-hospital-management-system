<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Login extends Model
{
    use HasFactory;
    protected $table="login_m";
    protected $primarykey = "login_id";
    /*protected $fillable = [
        'login_id',
        'user_id',
        'status',
        'login_datetime',
        'logout_datetime',
    ];*/
}
