<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescribed_Medicine extends Model
{
    use HasFactory;
    protected $table="prescribed_medicine_t";
    protected $primarykey = "prescribed_mdicine_id";
   /* protected $fillable = [
        'prescribed_medicine_id',
        'prescription_id',
        'medicine_id',
        'number_of_dose',
        'medicine_note',
        'user_id',
        'date_time',

    ];*/
}
