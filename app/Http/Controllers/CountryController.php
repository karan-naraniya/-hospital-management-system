<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;

class CountryController extends Controller
{
    //
    public function index()
    {
        $country=Country::all();
        return view('doctor',['users'=>$country]);


    }
    public function add(Request $r)
    {
        $Country=new Country;
        $Country->country_name='India';
        $Country->save();

        $Country=new Country;
        $Country->country_name='Canada';
        $Country->save();

        $Country=new Country;
        $Country->country_name='Argentina';
        $Country->save();

        $Country=new Country;
        $Country->country_name='Bangladesh';
        $Country->save();

        $Country=new Country;
        $Country->country_name='US';
        $Country->save();

        $Country=new Country;
        $Country->country_name='Italy';
        $Country->save();

        $Country=new Country;
        $Country->country_name='Brazil';
        $Country->save();

        $Country=new Country;
        $Country->country_name='Australia';
        $Country->save();



    }
}
?>