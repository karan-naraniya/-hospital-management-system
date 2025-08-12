<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Death_Record extends Model
{
    use HasFactory;
    protected $table="death_record_m";
    protected $primarykey = "death_record_id";
    /*protected $fillable = [
        'death_record_id',
        'patient_id',
        'doc_id',
        'death_datetime',
        'hospital_id',
        'remark'

    ];*/
}
?>