<?php
 
namespace App\Http\Controllers;

 
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
//use Illuminate\Support\Facades\Auth;

use Session;
use Config;
use Validator;
use Auth;
 
class UserController extends Controller
{
    /**
     * Show the profile for a given user.
     */
    public function index(Request $request)
    {
        return view('front/index');
    }

   
    public function login(Request $request)
    {
        return view('front/login');
    }

    public function register(Request $request)
    {
        return view('front/register');
    }

    public function store(Request $request)
    {
        try {
            $input = $request->all();
            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'patient';

           
            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store1(Request $request)
    {
        try {
            $input = $request->all();

            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'doctor';

            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function store2(Request $request)
    {
        try {
            $input = $request->all();

            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'receptionist';

            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function store3(Request $request)
    {
        try {
            $input = $request->all();

            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'pharmacist';

            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function store4(Request $request)
    {
        try {
            $input = $request->all();

            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'pathologist';

            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function store5(Request $request)
    {
        try {
            $input = $request->all();

            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'hospital_admin';

            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function store6(Request $request)
    {
        try {
            $input = $request->all();

            $planDataArr['firstname'] = isset($input['firstname']) ? $input['firstname'] : '';
            $planDataArr['middlename'] = isset($input['middlename']) ? $input['middlename'] : '';
            $planDataArr['lastname'] = isset($input['lastname']) ? $input['lastname'] : '';
            $planDataArr['email_id'] = isset($input['email_id']) ? $input['email_id'] : '';
            $planDataArr['mobile_no'] = isset($input['mobile_no']) ? $input['mobile_no'] : '';
            $planDataArr['date_of_birth'] = isset($input['date_of_birth']) ? $input['date_of_birth'] : '';
            $planDataArr['gender'] = isset($input['gender']) ? $input['gender'] : '';
            $planDataArr['address_line_1'] = isset($input['address_line_1']) ? $input['address_line_1'] : '';
            $planDataArr['address_line_2'] = isset($input['address_line_2']) ? $input['address_line_2'] : '';
            $planDataArr['landmark'] = isset($input['landmark']) ? $input['landmark'] : '';
            $planDataArr['city_id'] = isset($input['city_id']) ? $input['city_id'] : '';
            $planDataArr['pincode'] = isset($input['pincode']) ? $input['pincode'] : '';
            $planDataArr['landlineno'] = isset($input['landlineno']) ? $input['landlineno'] : '';
            $planDataArr['mobileno'] = isset($input['mobileno']) ? $input['mobileno'] : '';
            $planDataArr['user_image'] = isset($input['user_image']) ? $input['user_image'] : '';
            $planDataArr['blood_group'] = isset($input['blood_group']) ? $input['blood_group'] : '';
            $planDataArr['alternate_email'] = isset($input['alternate_email']) ? $input['alternate_email'] : '';
            $planDataArr['alternate_mobile'] = isset($input['alternate_mobile']) ? $input['alternate_mobile'] : '';
            $planDataArr['user_type_id'] = isset($input['user_type_id']) ? $input['user_type_id'] : '';
            $planDataArr['password'] = isset($input['password']) ? Hash::make($input['password']): '';
            $planDataArr['ques_id'] = isset($input['ques_id']) ? $input['ques_id'] : '';
            $planDataArr['answer'] = isset($input['answer']) ? $input['answer'] : '';
            $planDataArr['user_role'] = 'super_admin';

            $checkUser = User::where('email', $input['email'])->first();
            if($checkUser)
            {
                return redirect()->back()->with('error', 'Email address already register! Please register with another email.')->withInput();
            }

            User::create($planDataArr);

            return redirect()->route('login')->with('success', 'User register successfully.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function __construct()
    {
        $this->middleware('guest')->except([
            'logout', 'dashboard'
        ]);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        /*print_r($request->all());
        die;*/
    
        if(Auth::attempt($credentials))
        {
            $request->session()->regenerate();
            return redirect()->route('dashboard')
                ->withSuccess('You have successfully logged in!');
        }

        return back()->withErrors([
            'email' => 'Your provided credentials do not match in our records.',
        ])->onlyInput('email');





        
        
    } 
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->withSuccess('You have logged out successfully!');;
    }    

    public function dashboard(Request $request)
    { 
        if(auth::check())
        {
          //return view('front/dashboard');
        
        
       if(Auth::user()->user_role == 'super_admin')
        {
            return view('front/crop')
                ->withSuccess('You have successfully logged in!');
        }
       elseif(Auth::user()->user_role == 'Hospital_admin')
       {
            return view('front/deal')
                ->withSuccess('You have successfully logged in!');
       }
        elseif(Auth::user()->user_role == 'doctor')
        {
            return view('front/apmc')
                ->withSuccess('You have successfully logged in!');
        }
        elseif(Auth::user()->user_role == 'patient')
        {
            return view('front/apmc')
                ->withSuccess('You have successfully logged in!');
        }
        elseif(Auth::user()->user_role == 'pathologist')
        {
            return view('front/apmc')
                ->withSuccess('You have successfully logged in!');
        }
        elseif(Auth::user()->user_role == 'pharmacist')
        {
            return view('front/apmc')
                ->withSuccess('You have successfully logged in!');
        }
        elseif(Auth::user()->user_role == 'receptionist')
        {
            return view('front/apmc')
                ->withSuccess('You have successfully logged in!');
        }
        
    
      /* echo "</pre>";
        print_r(Auth::user()->user_role);
        die;*/
    }
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email'); 
        
    } 
}