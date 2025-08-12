<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        // Authentication passed...
        $userType = auth()->user()->user_type_id;
dd( $userType);
        if ($userType == 1) {
            return redirect()->route('admindashboard');
        } elseif ($userType == 2) {
            return redirect()->route('hospitaladmindashboard');
        }
        else{
            return redirect()->route('home2');
        }
    }

    return redirect()->back()->withInput()->withErrors(['email' => 'Invalid email or password']);
}

}
