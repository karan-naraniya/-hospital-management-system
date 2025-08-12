<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;
    protected $table = "ward_m";
    protected $primarykey = "ward_id";
    /*protected $fillable = [
        'ward_id',
        'ward_type',
        'status',
        'hospital_id',
        'ward_charges',
    ];*/
}
