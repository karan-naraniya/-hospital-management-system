<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultancy extends Model
{
    use HasFactory;
    protected $table="consultancy_t";
    protected $primarykey = "consultancy_id";
    /*protected $fillable = [
        'consultancy_id',
        'patient_id',
        'hospital_id',
        'doc_id',
        'patient_treatement_id',
        'date_time',
        'prescription_id',
        'appointment_id',
        'appointment_remarks',
    ];*/
}
