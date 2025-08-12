<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surgery extends Model
{
    use HasFactory;
    protected $table = "surgery_m";
    protected $primarykey = "surgery_id";
   /* protected $fillable = [
        'surgery_id',
        'surgery_name',
        'surgery_cost',
        'description',
        'hospital_id',
    ];*/
}
