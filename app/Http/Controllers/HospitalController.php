<?php

namespace App\Http\Controllers;
use App\Models\Hospital;
use App\Models\Department;
use App\Models\Country;
use App\Models\State;
use App\Models\Hospital_Type;
use App\Models\Hospital_Admin;
use App\Models\Doctor;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use App\Models\Security_Questions;

use App\Models\City;

use Illuminate\Http\Request;

class HospitalController extends Controller
{
    //
    //appointment form
    public function show()
    {
        $hos=Hospital::all();
        return view('appointment')->with(compact('hos'));

    }
    
    public function getDepartments($hospitalId)
    {
        $departments = Department::where('hospital_id', $hospitalId)->get();
        return response()->json($departments);
    }
    public function getDoctors($hospitalId,$departmentId)
    {//dd("called doctor");
        $doctors = Doctor::where('department_id',$departmentId)->get();
        return response()->json($doctors);
    }
    //register form
    public function showregi()
    {
        $coun=Country::all();
       // $usertype=User_type::all();

        $ques=Security_Questions::all();
        return view('registration')->with(compact('coun','ques'));

    }
    public function getStates($countryid)
    {
        $states = State::where('country_id', $countryid)->get();
        return response()->json($states);
    }
    public function getCities($c_id,$stateid)
    {
        $cities = City::where('state_id', $stateid)->get();
        return response()->json($cities);
    }
//add hospital form
 public function showcities()
    {
        $types=Hospital_Type::all();
        $cities=City::all();
        return view('hospitalregister')->with(compact('cities','types'));

    }
    //add hospital fetails
    function addhospital(Request $req)
    { 
        $h=new Hospital;
        $h->fullname=$req->fullname;
        $h->hospital_license_no=$req->hospital_license_no;
        $h->estd_year=$req->estd_year;
        $h->landlineno=$req->landlineno;
        $h->mobileno=$req->mobileno;
        $h->email_id=$req->email_id;
        $h->address_line_1=$req->address_line_1;
        $h->address_line_2=$req->address_line_2;
        $h->landmark=$req->landmark;
        $h->city_id=$req->city;
       // dd($req->hospital_type);
        $h->verification_status=$req->input('verification_status');
        $h->hospital_type_id=$req->input('hospital_type');
       $h->save() ;
       return redirect()->back()->with('success', 'Form submitted successfully.');;

    }
    //add hospital admin form
    public function showaddhospitaladmin()
    {
        $country=Country::all();
      
        $hospitals=Hospital::all();
        $ques=Security_Questions::all();
        return view('hospitaladminregister')->with(compact('country','ques','hospitals'));
    }

    //add hospital admin details
    function addhospitaladmin(Request $req)
    {
        $u=new User;
        $imagePath = $req->file('user_image')->store('images');
        $u->firstname=$req->firstname;
        $u->middlename=$req->middlename;
        $u->lastname=$req->lastname;
        $u->gender=$req->input('gender');
        $u->date_of_birth=$req->date_of_birth;
        $u->user_type_id=$req->usertype;
        $u->email_id=$req->email_id;
        $u->address_line_1=$req->address_line_1;
        $u->address_line_2=$req->address_line_2;
        $u->landmark=$req->landmark;
        $u->city_id=$req->city;
        $u->pincode=$req->pincode;
        $u->landlineno=$req->landlineno;
        $u->mobileno=$req->mobileno;
        $u->user_image = $imagePath;
        $u->blood_group=$req->blood_group;
        $u->alternate_email=$req->alternate_email;
        $u->alternate_mobile=$req->alternate_mobile;
        $u->password=Hash::make($req->password);
        $u->ques_id=$req->ques;
        $u->answer=$req->answer;
        $u->save();
        $latestUser = User::orderBy('user_id', 'desc')->first();
        $userId = $latestUser->user_id;
        $h=new Hospital_Admin;
        $h->user_id=$userId; 
        $h->hospital_id=$req->input('hospital');
        $h->save() ;
       return redirect()->back()->with('success', 'Form submitted successfully.');;

    }

  
}