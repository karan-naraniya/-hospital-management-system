<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class demo extends Model
{
    use HasFactory;
    protected $table="demo";
    protected $primarykey = "s_id";
    protected $fillable = [
        's_nm', 's_email',
        // Add other fields if necessary
    ];
}
