<?php

namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\Security_Questions;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index()
    {
        // Logic for the admin dashboard
        return view('admindashboard');
    }
    }
