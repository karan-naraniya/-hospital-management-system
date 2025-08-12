<?php

namespace App\Models;
use Illuminate\Contracts\Auth\Authenticatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model implements Authenticatable
{
    use HasFactory;
    protected $table="user_m";
    protected $primarykey = "user_id";
    protected $attributes = [
        'user_type_id' => 4 // Set your default value here
    ];
    public function patients()
    {
        return $this->hasMany(Patient::class, 'user_id');
    }
    protected $fillable = [
        'user_id',
        'firstname',
        'lastname',
        'date_of_birth',
        'address_line_1',
        'landmark',
        'email_id',
        'mobileno',
        'alternate_mobile',
        'ques_id',
        'middlename',
        'gender',
        'user_image',
        'city_id',
        'address_line_2',
        'pincode',
        'landlineno',
        'blood_group',
        'alternate_email',
        'answer',
        'user_type_id',
        'password'
    ];
    public function userType()
    {
        return $this->belongsTo(UserType::class);
    }
    public function getAuthIdentifierName()
    {
        return 'id'; // Assuming 'id' is the primary key of your users table
    }

    public function getAuthIdentifier()
    {
        return $this->getKey();
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    // Implementing methods for handling remember tokens
    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }
    public function patient()
    {
        return $this->hasOne(Patient::class);
    }
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }
   

}
