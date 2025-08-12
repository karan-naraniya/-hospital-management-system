<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;
    protected $table="prescription_t";
    protected $primarykey = "prescription_id";
    /*protected $fillable = [
        'prescription_id',
        'patient_treatment_id',
        'appointment_id',
        'prescription_note',
        'doc_id',
        'patient_id',

    ];*/
}
