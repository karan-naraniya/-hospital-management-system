<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;
    protected $table="doctor_m";
    protected $primarykey = "doctor_id";
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function speciality()
    {
        return $this->hasMany(Speciality::class, 'speciality_id');
    }
    public function getAvailableTimeSlots()
    {
        // Implement your logic here to fetch available time slots for the doctor
        // You may need to consider existing appointments and other constraints
        
        // Return dummy data for demonstration
        return [
            '9:00 AM',
            '10:00 AM',
            '11:00 AM',
            // Add more time slots as needed
        ];
    }
    /*protected $fillable = [
        'doc_id',
        'user_id',
        'doc_type',
        'start_date',
        'end_date',
        'fees_in_patient',
        'fees_out_patient',
        'follow_up_fees',
        'hospital_id',
        'doc_license_id',
        'speciality_id',
    ];*/
}
