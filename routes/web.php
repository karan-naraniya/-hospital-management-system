<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\HospitalAdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DataStoreController;
use App\Http\Controllers\PatientController;

use App\Http\Controllers\FetchDataController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

use App\Http\Controllers\CityController;
use App\Http\Controllers\DeptController;

//use App\Http\Controllers\DepartmentController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::view('/about','about');
Route::view('/departmentsingle','department-single');
Route::view('/','home-2')->name('home2');
Route::view('/regi','regi');
Route::view('/registration','registration');
//Route::view('/superadmindashboard','superadmindashboard');
//Route::view('/hospitaladmindashboard','hospitaladmindashboard');
//Route::view('/patientdashboard','patientdashboard');

Route::view('/hospitalregister','hospitalregister')->name('hospitalregister');
Route::view('/hospitaladminregister','hospitaladminregister')->name('hospitaladminregister');
Route::get('/hospitaladminregister',[HospitalController::class,'showaddhospitaladmin']);
Route::any('/addhospitaladmin',[HospitalController::class,'addhospitaladmin']);

Route::get('/hospitalregister',[HospitalController::class,'showcities']);
Route::get('/addhospital',[HospitalController::class,'addhospital']);
Route::view('/hospitalpatients','hospitalpatients');

Route::view('/contact','contact');
Route::view('/departments','departments');
Route::view('/doctor','doctor');
Route::view('/index','index')->name('index');

Route::view('/register','register');
Route::view('/charts1','charts-1');
Route::view('/charts2','charts-2');
Route::view('/aboutnewappointment','aboutnewappointment');
Route::get('/appointments/{id}/newdetails', [AppointmentController::class,'newdetails'])->name('appointments.newdetails');

Route::view('/aboutconfirmedappointment','aboutconfirmedappointment');
Route::get('/appointments/{id}/confirmeddetails', [AppointmentController::class,'confirmeddetails'])->name('appointments.confirmeddetails');


Route::view('/aboutdoctor','about-doctor');
Route::view('/aboutpatient','about-patient');
Route::get('/aboutpatient',[PatientController::class,'fetchPatientDetails']);


Route::view('/accordions','accordions');
Route::view('/addstaff','add-staff');
Route::get('/addstaff',[HospitalAdminController::class,'showaddstaff']);
Route::post('/addstaffdetails',[HospitalAdminController::class,'addstaffdetails']);

Route::view('/appointment','appointment')->name('appointment');
Route::view('/adddoctor','add-doctor1');
Route::get('/adddoctor',[HospitalAdminController::class,'showadddoctor']);
Route::post('/adddoctordetails',[HospitalAdminController::class,'adddoctordetails']);
Route::view('/appointments','appointments');
Route::get('/appointments',[AppointmentController::class,'allAppointments']);

Route::view('/addpatient','add-patient');
Route::view('/addpayment','add-payment');
Route::view('/addroom','add-room');
//Route::get('/appointments',[AppointmentController::class,'getappointments']);
Route::view('/newappointments','newappointments')->name('newappointments');
Route::get('/newappointments',[AppointmentController::class,'newAppointments']);

Route::post('/appointments/{id}/accept', [AppointmentController::class,'accept'])->name('appointments.accept');


Route::view('/bookedappointments','bookedappointments')->name('bookedappointments');
Route::get('/bookedappointments',[AppointmentController::class,'confirmedAppointments']);
Route::post('/appointments/{id}/cancel', [AppointmentController::class,'cancel'])->name('appointments.cancel');

Route::view('/cancelledappointments','cancelledappointments')->name('cancelledappointments');
Route::get('/cancelledappointments',[AppointmentController::class,'cancelledAppointments']);



Route::view('/blankpage','blank-page');
Route::view('/buttons','buttons');
Route::view('/cards','cards');
Route::view('/carousel','carousel');
Route::view('/doctors','doctors');
Route::view('/editappointment','edit-appointment');
Route::view('/editdoctor','edit-doctor');
Route::get('/editdoctor',[HospitalAdminController::class,'showeditdoctor']);
Route::get('/editdoctor/{userId}',[HospitalAdminController::class,'fetchDoctorData'])->name('editdoctor');
Route::post('/updatedoctor', [DoctorController::class, 'update'])->name('updatedoctor');

Route::get('/editstaff',[HospitalAdminController::class,'showeditstaff']);
Route::get('/editstaff/{userId}',[HospitalAdminController::class,'fetchStaffData'])->name('editstaff');
Route::post('/updatestaff', [HospitalAdminController::class, 'updatestaff'])->name('updatestaff');


Route::view('/editpatient','edit-patient');
Route::view('/editroom','edit-room');
Route::view('/faq','faq');
Route::view('/fontawesome','font-awesome');
Route::view('/forms','forms');
Route::view('/rooms','rooms');
Route::view('/grid','grid');
Route::view('/invoice','invoice');
Route::view('/lists','lists');
Route::view('/map1','map-1');
Route::view('/map2','map-2');
Route::view('/modals','modals');
Route::view('/notificationsalert','notifications-alert');
Route::view('/pagination','pagination');
Route::view('/patients','patients');
Route::get('/patients',[FetchDataController::class,'fetchpatients']);
Route::view('/staffs','staffs');

Route::view('/payments','payments');
Route::view('/pricing','pricing');
Route::view('/progressbars','progress-bars');
Route::view('/tables','tables');
Route::view('/tabs','tabs');

Route::view('/themify','themify');
Route::view('/typography','typography');
Route::any('/add',[CountryController::class,'add']);
Route::any('/adds',[StatController::class,'add']);
Route::any('/addc',[CityController::class,'add']);
Route::post('/storedata', [DataStoreController::class, 'store']);
Route::get('/appointment',[HospitalController::class,'show']);
Route::get('/registration',[HospitalController::class,'showregi']);
Route::group(['middleware' => ['web']], function () {
    // Your routes here
});
//Route::post('/addregister', [DataStoreController::class, 'addregister']);
Route::post('/addregi', [DataStoreController::class, 'addregi']);

Route::get('/appointment/{hospitalId}',[HospitalController::class,'getDepartments']);
Route::get('/appointment/{hospitalId}/{departmentId}',[HospitalController::class,'getDoctors']);

Route::get('/appointment/{hospitalId}/{departmentId}/{doctorId}/{appointmentDate}',[AppointmentController::class,'getTimeSlots']);
Route::post('/addappointmentdetails',[AppointmentController::class,'addappointmentdetails']);


Route::get('/registration/{countryid}',[HospitalController::class,'getStates']);
Route::get('/registration/{c_id}/{stateid}',[HospitalController::class,'getCities']);
Route::view('/temp','temp');
Route::view('/datastore','datastore');
Route::any('/add',[DataStoreController::class,'adddata']);



Route::get('/states', 'StateController@getStates')->name('states.get');
Route::view('/signup','signup');


// Route to handle the login form submission
//Route::post('/login', [LoginController::class, 'logintypecheck']);
//Route::view('/login','login1');
//Route::post('/login', [AuthController::class, 'login'])->name('login');
// Route to handle user logout
Route::any('/logout', [LoginController::class, 'logout'])->name('logout');
// web.php
/*Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', 'AdminController@index')->name('admindashboard');
    // Add more admin routes here
});

Route::middleware(['auth', 'hospitaladmin'])->group(function () {
    Route::get('/hospitaladmin', 'HospitalAdminController@index')->name('hospitaladmindashboard');
    // Add more hospital admin routes here
});*/

//Route::get('appointment/{doctorId}/{appointmentDate}', 'AppointmentController@getAvailableSlots');
Route::view('/login','login')->name('login');
Route::post('/login', [LoginController::class, 'authenticated']);
//Route::get('/superadmindashboard', 'SuperAdminController@index')->name('superadmindashboard');
//Route::get('/hospitaladmindashboard', 'UserAsminController@dashboard')->name('hospitaladmindashboard');
Route::middleware('auth')->group(function () {
    Route::get('/superadmindashboard', [LoginController::class, 'authenticated'])->name('superadmindashboard');
    Route::get('/hospitaladmindashboard', [LoginController::class, 'authenticated'])->name('hospitaladmindashboard');
    Route::get('/doctordashboard', [LoginController::class, 'authenticated'])->name('doctordashboard');
    Route::get('/patientdashboard', [LoginController::class, 'authenticated'])->name('patientdashboard');
});

/*Route::get('/superadminadmindashboard', function(){
    return view('superadmindashboard');
})->name('hospitaladmindashboard');
Route::get('/superadminadmindashboard', function(){
    return view('hospitaladmindashboard');
})->name('hospitaladmindashboard');
Route::get('/doctordashboard', function(){
    return view('doctordashboard');
})->name('doctordashboard');
Route::get('/patientdashboard', function(){
    return view('patientdashboard');
})->name('patientdashboard');*/
//Route::get('/hospitaladmindashboard', 'HospitalAdminController@index')->name('hospitaladmindashboard');
//Route::get('/home2', 'HomeController@index')->name('home2');

Route::get('/patients', [FetchDataController::class, 'fetchpatient'])->name('patients');
Route::get('/doctors', [FetchDataController::class,'fetchdoctor'])->name('doctors');
Route::get('/staffs', [FetchDataController::class, 'fetchstaff'])->name('staffs');

//Route::get('/doctors', [FetchDataController::class, 'calculateExperience'])->name('calculate.experience');

//Route::get('/doctordashboard',[FetchDataController::class, 'fetchdoctordetails'])->name('doctordashboard');
//Route::get('/patientdashboard',[FetchDataController::class, 'fetchpatientdetails'])->name('patientdashboard');
Route::get('/hpatients', [FetchDataController::class, 'fetchpatienth'])->name('hpatients');
