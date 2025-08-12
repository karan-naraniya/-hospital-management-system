<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;
    protected $table="hospital_m";
    protected $primarykey = "hospital_id";
    
    public function dept()
    {
        return $this->hasMany(Department::class);
    }
   /* protected $fillable = [
        'hospital_id',
        'fullname',
        'hospital_license_no',
        'estd_year',
        'mobileno',
        'landlineno',
        'email_id',
        'address_line_1',
        'address_line_2',
        'landmark',
        'city_id',
        'registration_datetime',
        'verification_status',
        'user_id',
    ];
    i made a hospital names dropdown in it data comes from hospital table in database if i select one hospital below departments dropdown only that selected hospital departmnents how i can do that in laravel*/
}
