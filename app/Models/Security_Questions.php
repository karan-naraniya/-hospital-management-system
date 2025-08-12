<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Security_Questions extends Model
{
    use HasFactory;
    protected $table="security_questions_m";
    protected $primarykey = "ques_id";
   /* protected $fillable = [
        'ques_id',
        'question',
        
    ];*/
}
