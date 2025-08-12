<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor_Schedule extends Model
{
    use HasFactory;
    protected $table="doctor_schedule_t";
    protected $primarykey = "doctor_schedule_id";
    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }
   /* protected $fillable = [
        'doc_schedule_id',
        'doc_id',
        'day',
        'shift_id',
        'remarks',
    ];*/
}
