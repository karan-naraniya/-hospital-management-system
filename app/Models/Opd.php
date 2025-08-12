<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    use HasFactory;
    protected $table="opd_t";
    protected $primarykey = "opd_id";
    /*protected $fillable = [
        'opd_id',
        'patient_treatment_id',
        'appointment_id',       
        'prescription_id',
        'payment_id',

    ];*/
}
