<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lab_Assign_Test extends Model
{
    use HasFactory;
    protected $table="lab_assign_test_t";
    protected $primarykey = "lab_assign_id";
   /* protected $fillable = [
        'lab_assign_test_id',
        'patient_id',
        'doc_id',
        'lab_test_id',
        'prescription_id'

    ];*/
}
