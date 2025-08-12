<?php

namespace App\Http\Controllers;
use App\Models\demo;
use App\Models\User;
use App\Models\Patient;

use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


use Illuminate\Http\Request;

class DataStoreController extends Controller
{
    //
    //insert in demo
    function adddata(Request $req)
    {
        $d=new demo;
        $d->s_nm=$req->s_nm;
        $d->s_email=$req->s_email;
        $d->save() ;
       return redirect('datastore');

    }
    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            's_nm' => 'required|string|max:255',
            's_email' => 'required|email|unique:demo,s_email',
            // Add more validation rules as needed
        ]);

        // Store the data in the database
        demo::create($validatedData);

        // Redirect the user after successful submission
        //dd(session('success'));
        //dd(session()->all()); $u->middlename=$req->middlename;
        //return back()->with('success', 'Data stored successfully!');

       return redirect('datastore')->with('success', 'Data stored successfully!');
    }
   function addregi(Request $req)
    { // dd("called");
       // dd($req->city);
        $u=new User;
        /*$req->validate([
            'user_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            // Add validation rules for other form fields
        ]);*/
        $imagePath = $req->file('user_image')->store('images');
       

       // $imagePath = $req->file('user_image')->store('images');
        $u->firstname=$req->firstname;
        $u->middlename=$req->middlename;
        $u->lastname=$req->lastname;
        $u->gender=$req->input('gender');
        $u->date_of_birth=$req->date_of_birth;
        $u->email_id=$req->email_id;
        $u->address_line_1=$req->address_line_1;
        $u->address_line_2=$req->address_line_2;
        $u->landmark=$req->landmark;
        $u->city_id=$req->city;
        $u->pincode=$req->pincode;
        $u->landlineno=$req->landlineno;
        $u->mobileno=$req->mobileno;
        $u->user_image = $imagePath;
        //$u->user_image=$req->$imagePath;//user_image;
        $u->blood_group=$req->blood_group;
        $u->alternate_email=$req->alternate_email;
        $u->alternate_mobile=$req->alternate_mobile;
        $u->password=Hash::make($req->password);
        $u->ques_id=$req->ques;
        $u->answer=$req->answer;
       $u->save() ;
       $latestUser = User::orderBy('user_id', 'desc')->first();
       $userId = $latestUser->user_id;

       $p=new Patient;
       $patientName = $latestUser->firstname . ' ' . $latestUser->middlename . ' ' . $latestUser->lastname;
       $p->patient_name=$patientName;
       $p->user_id= $userId;
       $p->save();
       return redirect('/login')->with('success', 'Form submitted successfully.');;

    }
   
}

