<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;



class LoginController extends Controller
{
    //KASHISH TILWANI
    public function showLoginForm()
    {
        return view('login');
    }

    /*use AuthenticatesUsers;

    protected $redirectTo = '/home2'; // Default redirect path after login

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }*/

    protected function authenticated(Request $request)
    {
        $request->validate([
            'email_id' => 'required',
            'password' => 'required',
        ]);
        //dd('called');
        $credentials = $request->only('email_id', 'password');
        //dd($credentials);
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
  
            //dd($user);
        if ($user->user_type_id == 1)  // Check if user has admin role
            return view('superadmindashboard');
          elseif ($user->user_type_id == 2)  // Check if user has hospital admin role
            return view('hospitaladmindashboard');
            
            elseif ($user->user_type_id == 3)  {
            $userId = $user->user_id;
            //dd($userId);
            $user = User::where('user_id', $userId)->get();// Check if user has hospital admin role
            return view('doctordashboard' , ['user' => $user]);
            }
            elseif ($user->user_type_id == 4 ) {
            $userId = $user->user_id;
            //dd($userId);
            $user = User::where('user_id', $userId)->get();           
             return view('patientdashboard', ['user' => $user]);
            }
            
        }
        else {
            dd('failed');
            // Handle the failure, perhaps by redirecting back to the login page with an error message
            }
        return redirect()->route('login')->withError('Invalid email or password.');
    }

   

/*protected function authenticated(Request $request)
{
    $request->validate([
        'email_id' => 'required',
        'password' => 'required',
    ]);

    $credentials = $request->only('email_id', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        if ($user->user_type_id === 1) { // Check if user has super admin role
            return redirect()->route('superadmindashboard');
        } elseif ($user->user_type_id === 2) { // Check if user has hospital admin role
            return redirect()->route('hospitaladmindashboard');
        } else { // Default redirect for other users
            return redirect()->route('home2');
        }
    } else {
        // Handle the failure, perhaps by redirecting back to the login page with an error message
        return redirect()->route('login')->withErrors(['error' => 'Invalid email or password.']);
    }
}*/

}