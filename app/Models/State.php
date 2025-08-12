<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = "state_m";
    protected $primarykey = "state_id";
    public function contry()
    { 
     return $this->belongsTo(Country::class);
    }
    public function city()
    {
        return $this->hasMany(City::class);
    }
    /*protected $fillable = [
        'state_id',
        'state_name',
        'country_id'
    ];*/
}
