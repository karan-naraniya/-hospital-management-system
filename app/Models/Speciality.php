<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Speciality extends Model
{
    use HasFactory;
    protected $table="speciality_m";
    protected $primarykey = "speciality_id";
    public function user()
    {
        return $this->belongsTo(Doctor::class, 'speciality_id');
    }
   /* protected $fillable = [
        'speciality_id',
        'speciality',
        
    ];*/
}
