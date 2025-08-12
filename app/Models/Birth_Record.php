<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Birth_Record extends Model
{
    use HasFactory;
    protected $table="birth_record_m";
    protected $primarykey = "birth_record_id";
   /* protected $fillable = [
        'birth_record_id',
        'patient_id',
        'doc_id',
        'birth_datetime',
        'hospital_id',
        'remark'

    ];*/
}
