<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;
    protected $table = "treatment_m";
    protected $primarykey = "treatment_id";
   /* protected $fillable = [
        'treatment_type_id',
        'treatment_description',
        'disease_id',
        'treatment_cost',
        'hospital_id',
    ];*/
}
