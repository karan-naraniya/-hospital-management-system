<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratory extends Model
{
    use HasFactory;
    protected $table="laboratory_m";
    protected $primarykey = "laboratory_id";
   /* protected $fillable = [
        'lab_test_id',
        'lab_test_name',
        'lab_test_cost',
        'description',
        
    ];*/
}
