<?php

namespace App\Http\Controllers;
use App\Models\Department;
//use App\Models\Hospital;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    //
    public function show()
    {
        $data=Department::with('dept')->get();
        return view('add-appointment')->with(compact('data'));


    }
   
}
