<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient_Treatment extends Model
{
    use HasFactory;
    protected $table="patient_treatment_t";
    protected $primarykey = "patient_treatment_id";
   /* protected $fillable = [
        'patient_treatment_id',
        'date_of_admission',
        'patient_id',
        'patient_type',
        'bed_id',
        'date_of_discharge',
        'treatment_type_id',
        'hospital_id',
    ];*/
}
