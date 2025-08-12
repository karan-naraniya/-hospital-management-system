<?php

namespace App\Http\Controllers;
use App\Models\Patient;
use App\Models\User;

use Illuminate\Http\Request;

class PatientController extends Controller
{
    //
    public function fetchPatientDetails(Request $request)
    {
        $userId = $request->user_id;
        
        // Assuming 'user_m' is the users table and 'patient_m' is the patients table
        $patients = User::where('user_id', $userId)
                        ->join('patient_m', 'user_m.user_id', '=', 'patient_m.user_id')
                        ->select('user_m.*', 'patient_m.*')
                        ->get();
    
        return view('about-patient', compact('patients'));
    }
}
