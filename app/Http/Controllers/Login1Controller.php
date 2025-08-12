<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;



class LoginController extends Controller
{
    //HONEY PATEL
    public function showLoginForm()
    {
        return view('login');
    }
  /*  public function login(Request $request)
    {
        
        $request->validate([
            'email_id'=>'required',
            'password'=>'required',
        ]);
        $credentials = $request->only('email_id', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication passed...
            return redirect()->route('home')->withSuccess('logged in successfully');
        }

        return redirect()->route('login')->withError('Invalid email or password.');
    }*/

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->withSuccess('you have logged out successfully');
    }
    public function logintypecheck(Request $request)
    {
        $request->validate([
            'email_id' => 'required',
            'password' => 'required',
        ]);
        $credentials = $request->only('email_id', 'password');
        //dd("called");
   // dd( $credentials);
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
       // dd("called");
       
          
            if ($user->user_type_id == 1) {
                return redirect()->route('admin')->withSuccess('Logged in successfully');
            } elseif ($user->user_type_id == 2) {
                return redirect()->route('hospitaladmin')->withSuccess('Logged in successfully');
            } else {
                return redirect()->route('home2')->withSuccess('Logged in successfully');
            }
        }
        else {
            dd('failed');
            // Handle the failure, perhaps by redirecting back to the login page with an error message
        }
    
        return redirect()->route('login')->withError('Invalid email or password.');
    }
       /* public function login(Request $request)
    {
        $request->validate([
            'email_id' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email_id', $request->email_id)->first();
        $pass = Hash::check($request->password, $user->password);
      //  dd($pass);
      if(Hash::check($request->password, $user->password))
      {
        Auth::login($user);
        return redirect()->intended('/addappointment')->withSuccess('Logged in successfully');
     }
       if (!$user || !Hash::check($request->password, $user->password)) {
            // Authentication failed

            return redirect()->route('login')->with('error', 'Invalid email or password.');
        }

        // Authentication passed

        Auth::login($user);
        return redirect()->intended('/addappointment')->withSuccess('Logged in successfully');
        return redirect()->route('login')->with('error', 'Invalid email or password.');
    }*/

}
