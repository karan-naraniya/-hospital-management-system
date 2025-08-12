<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_Document extends Model
{
    use HasFactory;
    protected $table = "user_document_m";
    protected $primarykey = "user_document_id";
    /*protected $fillable = [
        'user_document_id',
        'user_id',
        'document_path',
        'document_id',
    ];*/
}
