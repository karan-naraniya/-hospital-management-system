<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FetchDataController extends Controller
{
    //
    public function fetchpatient()
    {
        $patients = User::where('user_type_id', '4')->join('patient_m','patient_m.user_id','=','user_m.user_id')->get();
        return view('patients', ['patients' => $patients]);
    }

    public function fetchdoctor()
    {
        $doctors = User::where('user_type_id', '3')
        ->join('doctor_m','doctor_m.user_id','=','user_m.user_id')->get();
        return view('doctors', ['doctors' => $doctors]);
    }

    public function fetchhospitalpatients()
    {
        $doctors = User::where('hospital_id', '3')
        ->join('doctor_m','doctor_m.user_id','=','user_m.user_id')->get();
        return view('doctors', ['doctors' => $doctors]);
    }
    
    public function fetchstaff()
    {
        $staffs = User::where('user_type_id', '5')->join('staff_m','user_m.user_id','=','staff_m.user_id')
        ->select('user_m.*', 'staff_m.*')->get();
        return view('staffs', ['staffs' => $staffs]);
    }
    /*public function fetchdoctordetails()
    {
        $doctors = User::where('user_type_id', '3')->join('doctor_m','doctor_m.user_id','=','user_m.user_id')->get();
        return view('doctordashboard', ['doctors' => $doctors]);
    }

        protected function fetchpatientdetails()
        {
            $userId = Auth::id();
            $user = User::where('user_id', $userId)->get();
            //$user = User::find($userId);
            if ($user) {
                
            //$patients = User::where('user_type_id', '4')->join('patient_m','patient_m.user_id','=','user_m.user_id')->get();   
            return view('patientdashboard', ['user' => $user]);

        }
        else{

        dd('noo');
        }

}*/

}

