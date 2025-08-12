<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff_Qualification extends Model
{
    use HasFactory;
    protected $table="staff_qualification_t";
    protected $primarykey = "staff_qualifications_id";
   /* protected $fillable = [
        'staff_qualification_id',
        'staff_id',
        'qualification',
        'procurement_year',
        'institute_name',
        'passing_year',
    ];*/
}
