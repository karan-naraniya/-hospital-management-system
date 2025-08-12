<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $table="review_m";
    protected $primarykey = "review_id";
   /* protected $fillable = [
        'review_id',
        'email_id',
        'feedback',
        'star',
        'hospital_id',
        

    ];*/
}
