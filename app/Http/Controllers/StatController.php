<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stat;
class StatController extends Controller
{
    //
    public function add(Request $r)
    {
        $State=new State;
        $State->state_name='Andhra Pradesh';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Arunachal Pradesh';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Assam';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Bihar';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Chhatisgarh';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Goa';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Gujarat';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Haryana';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Himachal Pradesh';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Jharkhand';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Karnataka';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Kerela';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Madhya Pradesh';
        $State->country_id=1;
        $State->save();


        $State=new State;        
        $State->state_name='Maharashtra';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Manipur';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Meghalaya';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Mizoram';
        $State->country_id=1;
        $State->save();

        $State=new State;
        $State->state_name='Nagaland';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Odisha';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Punjab';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Rajasthan';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='Sikkim';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Tamil Nadu';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Telangana';
        $State->country_id=1;
        $State->save();

        $State=new State;
        $State->state_name='Tripura';
        $State->country_id=1;
        $State->save();

        $State=new State;  
        $State->state_name='Uttarakhand';
        $State->country_id=1;
        $State->save();

        $State=new State;        
        $State->state_name='Uttar Pradesh';
        $State->country_id=1;
        $State->save();

        $State=new State;       
        $State->state_name='West Bengal';
        $State->country_id=1;
        $State->save();

        #Canada
        $state=new state;
        $state->state_name='Alberta';
        $state->country_id=2;
        $state->save();

        $state=new state;       
        $state->state_name='British Columbia';
        $state->country_id=2;
        $state->save();

        $state=new state;       
        $state->state_name='Manitoba';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='New Brunswick';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Newfoundland and Labrador';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Northwest Territories';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Nova Scotia';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Nunavut';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Ontario';
        $state->country_id=2;
        $state->save();

        $state=new state;
       // $state->state_id=;
        $state->state_name='Prince Edward Island';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Quebec';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Saskatchewan';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Yukon';
        $state->country_id=2;
        $state->save();

        $state=new state;
        $state->state_name='Buenos Aires';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Catamarca';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Chaco';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Ciudad De Buenos Aires';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Chubut';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Cordoba';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Corrientes';
        $state->country_id=3;
        $state->save();


        $state=new state;
        $state->state_name='Entre Rios';
        $state->country_id=3;
        $state->save();


        $state=new state;
        $state->state_name='Formosa';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Jujuy';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Mendoza';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Misiones';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Neuquen';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='La Pampa';
        $state->country_id=3;
        $state->save();


        $state=new state;
        $state->state_name='La Rioja';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Rio Negro';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Salta';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='San Juan';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='San Luis';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Santa Cruz';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Santa Fe';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Santiago Del Estero';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Tierra Del Fuego';
        $state->country_id=3;
        $state->save();

        $state=new state;
        $state->state_name='Tucuman';
        $state->country_id=3;
        $state->save();

        #Bangladesh

        $state=new state;
        $state->state_name='Dhaka';
        $state->country_id=4;
        $state->save();

        $state=new state;
        $state->state_name='Chattogram';
        $state->country_id=4;
        $state->save();

        $state=new state;
        $state->state_name='Sylhet';
        $state->country_id=4;
        $state->save();

        $state=new state;
        $state->state_name='Khulna';
        $state->country_id=4;
        $state->save();

        $state=new state;
        $state->state_name='Barishal';
        $state->country_id=4;
        $state->save();

        $state=new state;
        $state->state_name='Mymensingh';
        $state->country_id=4;
        $state->save();


        $state=new state;
        $state->state_name='Rajshahi';
        $state->country_id=4;
        $state->save();


        $state=new state;
        $state->state_name='Rangpur';
        $state->country_id=4;
        $state->save();

        #US
        $State=new State;
        $State->state_name='Alaska';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='California';
        $State->country_id=5;         
        $State->save();

        $State=new State;
        $State->state_name='Georgia';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Hawaii';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Kansas';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Michigan';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Montana';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Nevada';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='New Jercey';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='New York';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='New Maxico';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='North Carolina';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Oregon';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Texas';
        $State->country_id=5;
        $State->save();

        $State=new State;
        $State->state_name='Washington';
        $State->country_id=5;
        $State->save();

        #ITALY
        $State=new State;
        $State->state_name='Abruzzi';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Calabria';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Campania';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Lazio';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Marche';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Molise';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Puglia';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='sicily';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Trentino';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Tuscany';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Umbria';
        $State->country_id=6;
        $State->save();

        $State=new State;
        $State->state_name='Veneto';
        $State->country_id=6;
        $State->save();

        #Brazil
        $State=new State;
        $State->state_name='Acre';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Amazonas';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Bahia';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Minas Gerais';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Pernambuco';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Rio de Janeiro';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Rio Grande do Sul';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Roraima';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Santa Catarina';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Sergipe';
        $State->country_id=7;
        $State->save();

        $State=new State;
        $State->state_name='Tocantins';
        $State->country_id=7;
        $State->save();

        #Austrailia
        $State=new State;
        $State->state_name='Australian Capital Territory';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='New South Wales';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='Northern Territory';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='Queensland';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='South Australia';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='Tasmania';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='Victoria';
        $State->country_id=8;
        $State->save();

        $State=new State;
        $State->state_name='Western Australia';
        $State->country_id=8;
        $State->save();

    }
}
