<?php

namespace App\Http\Controllers;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Shift;
use Carbon\Carbon;
use App\Models\Doctor_Schedule;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Http;


class AppointmentController extends Controller
{
    //
    function getappointments()
    {
        $appointments = Appointment::all()/*with('Patient', 'hospital', 'department')*/
        ->where('appointment_date', '>=', now()) // Assuming appointments that are yet to attend
        ->get();
        return view('appointments', compact('appointments'));
    } 
//new appointments
public function newAppointments()
{
    $newAppointments = Appointment::where('appointment_status', 'pending')
        ->join('hospital_m', 'appointment_t.hospital_id', '=', 'hospital_m.hospital_id')
        ->join('department_m', 'appointment_t.department_id', '=', 'department_m.department_id')
        ->join('doctor_m', 'appointment_t.doc_id', '=', 'doctor_m.doc_id')
        ->join('patient_m', 'appointment_t.patient_id', '=', 'patient_m.patient_id')

        ->select('appointment_t.*', 'hospital_m.fullname', 'department_m.department_name', 'doctor_m.doctor_name','patient_m.patient_name')
        ->get();
    return view('newappointments', ['newAppointments' => $newAppointments]);
}

//accept appointment 
public function accept($id)
    {
        Appointment::where('appointment_id', $id)
    ->update(['appointment_status' => 'confirmed']);
        return redirect()->back()->with('success', 'Appointment confirmed successfully.');
    }

//booked appointments
    public function confirmedAppointments()
    {
        $confirmedAppointments = Appointment::where('appointment_status', 'confirmed')
            ->join('hospital_m', 'appointment_t.hospital_id', '=', 'hospital_m.hospital_id')
            ->join('department_m', 'appointment_t.department_id', '=', 'department_m.department_id')
            ->join('doctor_m', 'appointment_t.doc_id', '=', 'doctor_m.doc_id')
            ->join('patient_m', 'appointment_t.patient_id', '=', 'patient_m.patient_id')

            ->select('appointment_t.*', 'hospital_m.fullname', 'department_m.department_name', 'doctor_m.doctor_name','patient_m.patient_name')
            ->get();
        return view('bookedappointments', ['confirmedAppointments' => $confirmedAppointments]);
    }

    //cancel appointment
    public function cancel($id)
    {
        Appointment::where('appointment_id', $id)
    ->update(['appointment_status' => 'cancelled']);
        return redirect()->back()->with('success', 'Appointment confirmed successfully.');
    }

    public function allAppointments()
    {
        $confirmedAppointments = Appointment::where('appointment_status', 'confirmed')
            ->join('hospital_m', 'appointment_t.hospital_id', '=', 'hospital_m.hospital_id')
            ->join('department_m', 'appointment_t.department_id', '=', 'department_m.department_id')
            ->join('doctor_m', 'appointment_t.doc_id', '=', 'doctor_m.doc_id')
            ->join('patient_m', 'appointment_t.patient_id', '=', 'patient_m.patient_id')

            ->select('appointment_t.*', 'hospital_m.fullname', 'department_m.department_name', 'doctor_m.doctor_name','patient_m.patient_name')
            ->get();
        return view('appointments', ['confirmedAppointments' => $confirmedAppointments]);
    }

    //new appointment details
    public function newdetails($id) 
    {
        try{
        $appointments =  Appointment::where('appointment_id', $id)
        ->join('hospital_m', 'appointment_t.hospital_id', '=', 'hospital_m.hospital_id')
        ->join('department_m', 'appointment_t.department_id', '=', 'department_m.department_id')
        ->join('doctor_m', 'appointment_t.doc_id', '=', 'doctor_m.doc_id')
        ->join('patient_m', 'appointment_t.patient_id', '=', 'patient_m.patient_id')

        ->select('appointment_t.*', 'hospital_m.fullname', 'department_m.department_name', 'doctor_m.doctor_name','patient_m.patient_name')
        ->get();
        //dd($appointment);
        return view('aboutnewappointment', compact('appointments'));
    }
    catch (ModelNotFoundException $e) {
        // Handle the case where the appointment with the given ID doesn't exist
        abort(404);
    }
    }

//confirmed appointment details
public function confirmeddetails($id) 
{
    try{
    $appointments =  Appointment::where('appointment_id', $id)
    ->join('hospital_m', 'appointment_t.hospital_id', '=', 'hospital_m.hospital_id')
    ->join('department_m', 'appointment_t.department_id', '=', 'department_m.department_id')
    ->join('doctor_m', 'appointment_t.doc_id', '=', 'doctor_m.doc_id')
    ->join('patient_m', 'appointment_t.patient_id', '=', 'patient_m.patient_id')

    ->select('appointment_t.*', 'hospital_m.fullname', 'department_m.department_name', 'doctor_m.doctor_name','patient_m.patient_name')
    ->get();
    //dd($appointment);
    return view('aboutconfirmedappointment', compact('appointments'));
}
catch (ModelNotFoundException $e) {
    // Handle the case where the appointment with the given ID doesn't exist
    abort(404);
}
}

//cancelled appointments
public function cancelledAppointments()
    {//$loggedInUserId = auth()->user_id();
       // $userId = $request->user_id;
        //dd($userId);
        $cancelledAppointments = Appointment::where('appointment_status', 'cancelled')
            ->join('hospital_m', 'appointment_t.hospital_id', '=', 'hospital_m.hospital_id')
            ->join('department_m', 'appointment_t.department_id', '=', 'department_m.department_id')
            ->join('doctor_m', 'appointment_t.doc_id', '=', 'doctor_m.doc_id')
            ->join('patient_m', 'appointment_t.patient_id', '=', 'patient_m.patient_id')

            ->select('appointment_t.*', 'hospital_m.fullname', 'department_m.department_name', 'doctor_m.doctor_name','patient_m.patient_name')
            ->get();
        return view('cancelledappointments', ['cancelledAppointments' => $cancelledAppointments]);
    }
    //addappointment timeslotes
    public function getAvailableSlots($hospitalId, $departmentId, $doctorId) 
    {
       /* // Fetch doctor's shift time and existing bookings for the given date
        $doctor = Doctor::find($doctorId);
        $shiftStart = $doctor->shift_start;
        $shiftEnd = $doctor->shift_end;*/
        $selectedDate = $request->input('appointment_date');
        // Get the day of the week (1 for Monday, 2 for Tuesday, etc.) for the selected date
        $dayOfWeek = Carbon::parse($selectedDate)->dayOfWeek;
    
        // Retrieve the doctor's schedule for the selected day of the week
        $doctorSchedule = Doctor_Schedule::where('doc_id', $doctorId)
        ->where('shift_date', $selectedDate)
            ->first();

            $shift = Shift::find($doctorSchedule->shift_id);
            $currentTime = $shift->start_time;
            $endTime = $shift->end_time;
        
        // Fetch existing bookings for the given date
        $bookedSlots = Appointment::where('doctor_id', $doctorId)
                                   ->whereDate('appointment_date', $appointmentDate)
                                   ->pluck('appointment_time')
                                   ->toArray();
    
        // Generate available time slots based on shift time and existing bookings
        $availableSlots = [];
        $currentTime = strtotime($shiftStart);
        $endTime = strtotime($shiftEnd);
        $interval = 30 * 60; // 30 minutes interval
    
        while ($currentTime < $endTime) {
            $slot = date('H:i', $currentTime);
            if (!in_array($slot, $bookedSlots)) {
                $availableSlots[] = $slot;
            }
            $currentTime += $interval;
        }
    
        return response()->json(['available_slots' => $availableSlots]);
    }
    
    
    
    public function getTimeSlots($hospitalId, $departmentId, $doctorId,$appointmentDate, Request $request)
    {//dd("called");
     //   $selectedDate = $request->input('appointment_date');
        $selectedDate =$appointmentDate;
    
        // Get the day of the week (1 for Monday, 2 for Tuesday, etc.) for the selected date
        $dayOfWeek = Carbon::parse($selectedDate)->dayOfWeek;
    //dd($dayOfWeek);
        // Retrieve the doctor's schedule for the selected day of the week
        $doctorSchedule = Doctor_Schedule::where('doc_id', $doctorId)
        ->where('shift_date', $selectedDate)
            ->first();
    dd($doctorSchedule);
        if (!$doctorSchedule) {
            // Handle case when doctor's schedule is not available for the selected day of the week
            return response()->json(['error' => 'Doctor schedule not available for the selected day'], 404);
        }
    
        // Get shift start time and end time from the shift table
        $shift = Shift::find($doctorSchedule->shift_id);
        $startTime = $shift->start_time;
        $endTime = $shift->end_time;
    
        // Retrieve already booked slots for the selected doctor on the selected date
        $bookedSlots = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $selectedDate)
            ->pluck('appointment_time')
            ->toArray();
    
        // Generate available time slots based on shift time and existing bookings
        $interval = 30; // Interval in minutes
        $timeSlots = [];
        $currentTime = Carbon::createFromTime($startTime->hour, $startTime->minute);
    
        while ($currentTime <= $endTime) {
            $timeSlot = $currentTime->format('H:i');
            if (!in_array($timeSlot, $bookedSlots)) {
                $timeSlots[] = $timeSlot;
            }
            $currentTime->addMinutes($interval);
        }
    
        return response()->json(['time_slots' => $timeSlots]);
    }
    
    //addappointment details
    function addappointmentdetails(Request $req)
    { 
        $a=new Appointment;
        $patientName =$req->patient_name;
        //dd($req->patient_name);
        $patient = Patient::where('patient_name', $patientName)->first();
        
        $patientId = $patient->patient_id;
       // dd($patientId);
        $a->patient_id =$patientId;

        $a->department_id=$req->input('department');
        $a->doc_id=$req->input('doctor');
        $a->problem=$req->problem;
        $appointment_date=$req->appointment;
        $a->appointment_date=$appointment_date;
        $doctorSchedules = Doctor_Schedule::where('doc_id', 3)
    ->whereDate('shift_date', $appointment_date)
    ->get();
    //dd($doctorSchedules);
   // $a->doc_schedule_id=$doctorSchedules->doc_schedule_id;
        
        $a->time_slot=$req->input('time_slot');
        $a->hospital_id=$req->input('hospital');
       
       $a->save() ;
       return redirect()->back()->with('success', 'Form submitted successfully.');;

    }
    //time slots
    public function showForm()
    {
        // Retrieve all booked time slots
        $bookedTimeSlots = Appointment::pluck('time_slot')->toArray();
        // Define all available time slots (you can adjust this according to your needs)
        $availableTimeSlots = [
            '9:00 AM - 10:00 AM',
            '10:00 AM - 11:00 AM',
            '11:00 AM - 12:00 AM',
            '12:00 PM - 1:00 PM',
            '1:00 PM - 2:00 PM',
            '2:00 PM - 3:00 PM',
            '3:00 PM - 4:00 PM',
            '4:00 PM - 5:00 PM',
            '5:00 PM - ',
        ];

        // Filter out booked time slots from available time slots
        $availableTimeSlots = array_diff($availableTimeSlots, $bookedTimeSlots);

        return view('appointment-form', compact('availableTimeSlots'));
    }
    //appointment payment

/*public function processPayment(Request $request)
{
    $paymentMode = $request->input('payment_mode');

    // Implement payment processing logic based on the selected payment mode
    if ($paymentMode === 'upi') {
        // Get necessary payment details from the request
        $name = $request->input('name');
        // Get other appointment details

        // Call UPI payment gateway API
        $response = Http::post('https://example-upi-gateway.com/api/pay', [
            'amount' => 500, // Payment amount in rupees
            'name' => $name, // Patient's name
            // Include other required parameters for UPI payment
        ]);

        // Check if the payment was successful
        if ($response->successful()) {
            // Payment successful, store appointment details and redirect
            // Store appointment details here
            return redirect()->route('success');
        } else {
            // Payment failed, handle error
            Log::error('UPI payment failed: ' . $response->body());
            return redirect()->back()->with('error', 'UPI payment failed. Please try again.');
        }
    }

    // If payment mode is not UPI
    return redirect()->back()->with('error', 'Invalid payment mode selected.');
}*/

}
