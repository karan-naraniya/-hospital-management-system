<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $table="country_m";
    protected $primarykey = "country_id" ;
    public function states()
    {
        return $this->hasMany(State::class);
    }
    /*protected $fillable = [
        'country_id',
        'country_name'

    ];*/
}
