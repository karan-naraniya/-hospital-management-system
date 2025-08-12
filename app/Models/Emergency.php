<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emergency extends Model
{
    use HasFactory;
    protected $table="emergency_t";
    protected $primarykey = "emergency_id";
    /*protected $fillable = [
        'emergency_id',
        'patient_treatment_id',
        'doc_id',
        'result',
        

    ];*/
}
