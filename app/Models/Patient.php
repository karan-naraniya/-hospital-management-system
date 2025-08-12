<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $table="patient_m";
    protected $primarykey = "patient_id";
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    protected $fillable = [
        'patient_id',
        'user_id',
        'is_emergency',
        'is_infant',
        'brought_by',
        'relation_with_patient'
        
    ];
}
