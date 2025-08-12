<?php

namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\Security_Questions;
use App\Models\Hospital;
use App\Models\Staff;

use App\Models\Staff_Qualification;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class HospitalAdminController extends Controller
{
    //
    public function index()
    {
        // Logic for the hospital admin dashboard
        return view('hospitaladmindashboard');
    }
     //show adddoctor
   public function showadddoctor()
   {
       $countries=Country::all();
       $hospitals=Hospital::all();
       $ques=Security_Questions::all();
       return view('add-doctor1')->with(compact('countries','ques','hospitals'));

   }
   //adddoctor details
   function adddoctordetails(Request $req)
{      $u=new User;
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

       $d=new Doctor;
       $d->user_id=$userId; 
       $d->doctor_name = $req->firstname . ' ' . $req->lastname;

       $d->doc_type=$req->input('doc_type');

       $d->start_date=$req->start_date;
       $d->hospital_id=$req->input('hospital');
       $d->department_id=$req->input('department');

       $d->fees_in_patient=$req->fees_in_patient;
       $d->fees_out_patient=$req->fees_out_patient;
       $d->follow_up_fees=$req->follow_up_fees;
       $d->doc_license_no=$req->doc_license_no;


       $d->speciality_name=$req->speciality_name;
       $d->doc_type=$req->doc_type;

       $d->save() ;
      return redirect()->back()->with('success', 'Form submitted successfully.');;

   }

   //show editdoctor details
   public function showeditdoctor()
   {//dd("called");
       $country=Country::all();
       $hospital=Hospital::all();
       return view('edit-doctor')->with(compact('country','hospital'));

   }

   

    public function fetchDoctorData($userId)
    {$user = User::where('user_id', $userId)->get();
        dd($user);
   dd($user->user_type_id);
        if ($user && $user->user_type_id == 3) {
        $doctorData = User::where('user_id', $userId)
        ->join('doctor_m', 'user_m.user_id', '=', 'doctor_m.user_id')
        ->select('user_m.*','doctor_m.*')
        ->get();
        dd( $doctorData );
        if ($doctorData) {
            return response()->json(['success' => true, 'doctorData' => $doctorData]);
        } else {
            return response()->json(['success' => false, 'message' => 'User ID is not valid or does not correspond to a doctor.']);
        }
    }
    }
    public function update(Request $request)
    {
        // Validate the incoming request data
        try {
            // Retrieve the user instance
            $user = User::findOrFail($request->userId);

            // Update the user data
            $user->update([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                // Update other fields as needed
            ]);

            // Optionally, you can also update the doctor data if necessary
             $doctor = Doctor::where('user_id', $request->userId)->firstOrFail();
            $doctor->update([
                 // Update doctor fields if necessary
             ]);

            return redirect()->back()->with('success', 'Doctor data updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update doctor data. ' . $e->getMessage());
        }
    
    }
    
//edit staff
public function showeditstaff()
{//dd("called");
    $country=Country::all();
    $hospital=Hospital::all();
    return view('edit-staff')->with(compact('country','hospital'));

}



 public function fetchStaffData($userId)
 {$user = User::where('user_id', $userId)->get();
     dd($user);
dd($user->user_type_id);
     if ($user && $user->user_type_id == 5) {
     $doctorData = User::where('user_id', $userId)
     ->join('staff_m', 'user_m.user_id', '=', 'staff_m.user_id')
     ->select('user_m.*','staff_m.*')
     ->get();
     dd( $doctorData );
     if ($doctorData) {
         return response()->json(['success' => true, 'doctorData' => $doctorData]);
     } else {
         return response()->json(['success' => false, 'message' => 'User ID is not valid or does not correspond to a doctor.']);
     }
 }
 }
 public function updatestaff(Request $request)
 {
     // Validate the incoming request data
     try {
         // Retrieve the user instance
         $user = User::findOrFail($request->userId);

         // Update the user data
         $user->update([
             'firstname' => $request->firstname,
             'lastname' => $request->lastname,
             'email' => $request->email,
             // Update other fields as needed
         ]);

         // Optionally, you can also update the doctor data if necessary
          $doctor = Staff::where('user_id', $request->userId)->firstOrFail();
         $doctor->update([
              // Update doctor fields if necessary
          ]);

         return redirect()->back()->with('success', 'Doctor data updated successfully!');
     } catch (\Exception $e) {
         return redirect()->back()->with('error', 'Failed to update doctor data. ' . $e->getMessage());
     }
 
 }


    public function updateold(Request $request)
    {
        $userId = $request->input('userId');
        
        // Retrieve the doctor's data
        $doctor = User::where('id', $userId)->where('user_type_id', 3)->first();

        // Check if the doctor exists and if the user is of type doctor
        if ($doctor) {
            // Update doctor's data
            $doctor->firstname = $request->input('firstname');
            // Add more fields as needed
            
            // Save the updated data
            $doctor->save();
            
            return redirect()->route('editdoctor')->with('success', 'Doctor data updated successfully!');
        } else {
            return redirect()->back()->with('error', 'User ID is not valid or does not correspond to a doctor.');
        }
    }

    //show addstaff
   public function showaddstaff()
   {
       $coun=Country::all();
       $hospitals=Hospital::all();
       $ques=Security_Questions::all();
       return view('add-staff')->with(compact('coun','ques','hospitals'));

   }
   //addstaff details
   function addstaffdetails(Request $req)
{      $u=new User;
       $imagePath = $req->file('user_image')->store('images');
       $u->firstname=$req->firstname;
       $u->middlename=$req->middlename;
       $u->lastname=$req->lastname;
       $u->gender=$req->input('gender');
       $u->date_of_birth=$req->date_of_birth;
       $u->user_type_id=$req->input('user_type');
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

       $s=new Staff;
       $s->user_id=$userId; 
       $s->user_type_id = $req->input('user_type');
       $s->date_of_joining = $req->date_of_joining;
       $s->save() ;
       $latestStaff = Staff::orderBy('staff_id', 'desc')->first();
       $staffId = $latestStaff->staff_id;

       $sq=new Staff_Qualification;
       $sq->staff_id=$staffId; 
       $sq->qualification=$req->qualification;
       $sq->procurement_year=$req->procurement_year;
       $sq->institute_name=$req->institute_name;
       $sq->passing_year=$req->passing_year;
       $sq->save();


      return redirect()->back()->with('success', 'Form submitted successfully.');;

   }

}
