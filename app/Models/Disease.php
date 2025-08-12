<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    use HasFactory;
    protected $table="disease_m";
    protected $primarykey = "disease_id";
    /*protected $fillable = [
        'disease_id',
        'disease_name',
        'symptoms',
    ];*/
}
