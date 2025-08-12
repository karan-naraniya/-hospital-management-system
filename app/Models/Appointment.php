<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $table="appointment_t";
    protected $primarykey = "appointment_id";
    protected $attributes = [
        'appointment_status' => "pending" // Set your default value here
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function edit(Appointment $appointment)
    {
        // Fetch appointment data and pass it to the view for editing
        return view('appointmentsedit', compact('appointment'));
    }

  /*  public function destroy(Appointment $appointment)
    {
        // Delete the appointment
        $appointment->delete();

        return redirect()->route('appointmentsindex')->with('success', 'Appointment deleted successfully');
    }
   /* public function update(Request $request, Appointment $appointment)
    {
        // Update appointment details without validation
        $appointment->update([
            'appointment_booking' => $request->input('appointment_booking'),
            'appointment_status' => $request->input('appointment_status'),
            'appointment_datetime' => $request->input('appointment_datetime'),
            'consultancy' => $request->input('consultancy'),
            // Add more fields as needed
        ]);
    
        return redirect()->route('appointmentsindex')->with('success', 'Appointment updated successfully');
    }*/
    
    /*protected $fillable = [
        'appointment_id',
        'doc_schedule_id',
        'appointment_booking',
        'appointment_status',
        'appointment_datetime',
        'hospital_id',
        'consultancy',
    ];*/
}
