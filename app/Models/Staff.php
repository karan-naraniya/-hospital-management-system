<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;
    protected $table="staff_m";
    protected $primarykey = "staff_id";
    
   /* protected $fillable = [
        'staff_id',
        'user_id',
        'date_of_joining',
        'designation_id',
    ];*/
}
