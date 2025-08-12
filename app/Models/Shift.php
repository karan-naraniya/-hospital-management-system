<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;
    protected $table="shift_m";
    protected $primarykey = "shift_id";
    public function docschedule()
    {
        return $this->hasMany(Shift::class);
    }
   /* protected $fillable = [
        'shift_id',
        'shift',
        'shift_start_time',
        'shift_end_time',
    ];*/
}
