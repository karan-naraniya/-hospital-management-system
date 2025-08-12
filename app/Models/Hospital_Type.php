<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital_Type extends Model
{
    use HasFactory;
    protected $table="hospital_type_m";
    protected $primarykey = "hospital_type_id";
   /* protected $fillable = [
        'hospital_type_id',
        'hospital_type',
        
    ];*/
}
