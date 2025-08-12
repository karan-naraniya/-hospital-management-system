<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table="city_m";
    protected $primarykey = "city_id";
    public function state()
    { 
     return $this->belongsTo(State::class);
    }
    /*protected $fillable = [
        'city_id',
        'city_name',
        'state_id'
    ];*/
}
