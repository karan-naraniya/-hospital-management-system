<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $table="department_m";
    protected $primarykey = "department_id";
    public function hosp()
    { 
     return $this->belongsTo(Hospital::class);
    }
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
    /*protected $fillable = [
        'department_id',
        'hospital_id',
        'department_name',
        'description',
    ];*/
}
