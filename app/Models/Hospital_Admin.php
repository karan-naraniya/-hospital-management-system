<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital_Admin extends Model
{
    use HasFactory;
    protected $table="hospital_admin_m";
    protected $primarykey = "ha_id";
   /* protected $fillable = [
        'ha_id',
        'hospital_id',
        'user_id',
    ];*/
}
