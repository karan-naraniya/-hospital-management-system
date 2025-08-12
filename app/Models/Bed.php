<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    use HasFactory;
    protected $table="bed_m";
    protected $primarykey = "bed_id";
   /* protected $fillable = [
        'bed_id',
        'bed_type',
        'ward_id',
        'status',
    ];*/
}

