<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $table="report_m";
    protected $primarykey = "report_id";
   /* protected $fillable = [
        'report_id',
        'lab_assign_test_id',
        'performed_lab_test_id',
        'performed_surgery_id',
        

    ];*/
}
