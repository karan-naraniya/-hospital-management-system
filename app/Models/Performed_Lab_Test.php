<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Performed_Lab_Test extends Model
{
    use HasFactory;
    protected $table="performed_lab_test_t";
    protected $primarykey = "performed_lab_test_id";
    /*protected $fillable = [
        'performed_lab_test_id',
        'staff_id',
        'patient_treatment_id',
        'test_results',
        'lab_assign_test_id',
        'lab_Ttst_id',

    ];*/
}
