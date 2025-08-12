<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;
    protected $table="medicine_m";
    protected $primarykey = "medicine_id";
   /* protected $fillable = [
        'medicine_id',
        'medicine_name',
        'medicine_price',
        'medicine_mfg_date',
        'medicine_exp_date',
        'medicine_manufacturer_name',

    ];*/
}
