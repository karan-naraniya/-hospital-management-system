<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_type extends Model
{
    use HasFactory;
    protected $table="user_type_m";
    protected $fillable=[
        'user_type_id',
        'user_type'
    ];
    public function users()
    {
        return $this->hasMany(User::class);
    }
    
}
