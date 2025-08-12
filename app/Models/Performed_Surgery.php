<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Performed_Surgery extends Model
{
    use HasFactory;
    protected $table="performes_surgery_t";
    protected $primarykey = "performed_surgery_id";
    /*protected $fillable = [
        'performed_surgery_id',
        'surgery_id',
        'doc_id',
        'patient_treatment_id',
        'surgery_results',

    ];*/
}
