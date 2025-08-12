<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ipd extends Model
{
    use HasFactory;
    protected $table="ipd_t";
    protected $primarykey = "ipd_id";
   /* protected $fillable = [
        'ipd_id',
        'patient_treatment_id',
        'doc_id',
        'bed_id',
        'staff_id',
        'report_id',
        'prescription_id',
        'appointment_id',
        'performed_surgery_id',
        'opd_id',
        'payment_id',
        'date_of_admit',
        'date_of_discharge',
        

    ];*/
}
