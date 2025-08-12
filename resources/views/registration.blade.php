<!DOCTYPE html>
<html lang="en">

<head>
<title>Curify Me</title>
<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,700" rel="stylesheet">
<link rel="stylesheet" href="{{URL::asset('./front/css/open-iconic-bootstrap.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/animateh.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/owl.carousel.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/owl.theme.default.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/magnific-popup.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/aos.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/ionicons.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/bootstrap-datepicker.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/jquery.timepicker.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/flaticon.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/icomoon.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/style.css')}}">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>


<script nonce="e9eff103-1f0d-4b4b-9c0e-f7f09f6acc8f">
try{
  (function(w,d){!function(j,k,l,m){j[l]=j[l]||{};j[l].executed=[];j.zaraz={deferred:[],listeners:[]};j.zaraz.q=[];j.zaraz._f=function(n){return async function(){var o=Array.prototype.slice.call(arguments);j.zaraz.q.push({m:n,a:o})}};for(const p of["track","set","debug"])j.zaraz[p]=j.zaraz._f(p);j.zaraz.init=()=>{var q=k.getElementsByTagName(m)[0],r=k.createElement(m),s=k.getElementsByTagName("title")[0];s&&(j[l].t=k.getElementsByTagName("title")[0].text);j[l].x=Math.random();j[l].w=j.screen.width;j[l].h=j.screen.height;j[l].j=j.innerHeight;j[l].e=j.innerWidth;j[l].l=j.location.href;j[l].r=k.referrer;j[l].k=j.screen.colorDepth;j[l].n=k.characterSet;j[l].o=(new Date).getTimezoneOffset();if(j.dataLayer)for(const w of Object.entries(Object.entries(dataLayer).reduce(((x,y)=>({...x[1],...y[1]})),{})))zaraz.set(w[0],w[1],{scope:"page"});j[l].q=[];for(;j.zaraz.q.length;){const z=j.zaraz.q.shift();j[l].q.push(z)}r.defer=!0;for(const A of[localStorage,sessionStorage])Object.keys(A||{}).filter((C=>C.startsWith("_zaraz_"))).forEach((B=>{try{j[l]["z_"+B.slice(7)]=JSON.parse(A.getItem(B))}catch{j[l]["z_"+B.slice(7)]=A.getItem(B)}}));r.referrerPolicy="origin";r.src="../../cdn-cgi/zaraz/sd0d9.js?z="+btoa(encodeURIComponent(JSON.stringify(j[l])));q.parentNode.insertBefore(r,q)};["complete","interactive"].includes(k.readyState)?zaraz.init():j.addEventListener("DOMContentLoaded",zaraz.init)}(w,d,"zarazData","script");})(window,document)}catch(e){throw fetch("/cdn-cgi/zaraz/t"),e;};
</script>
<script>
		
    $(document).ready(function() {
        $('#country').change(function() {
			
			//console.log(jQuery.fn.jquery);
            var countryid = $(this).val(); 
			
             // Move alert here after hospitalId is defined
			
            $.get('/registration/' + countryid, function(data) {
                $('#state').empty();
                $.each(data, function(index, state) {
                    $('#state').append('<option value="' + state.state_id + '">' + state.state_name + '</option>');
                });
            });
        });
   // });

   // $(document).ready(function() {
        $('#state').change(function() {
			
			//console.log(jQuery.fn.jquery);
            var c_id=null;
            var stateid = $(this).val(); 
			
             // Move alert here after hospitalId is defined
			
            $.get('/registration/' + c_id + '/' + stateid, function(data) {
                $('#city').empty();
              

                $.each(data, function(index, city) {
                 // alert(city.city_id);
                // alert(city.city_id);
                    $('#city').append('<option value="' + city.city_id + '">' + city.city_name + '</option>');
                });
                 alert(city.city_id);

            });
        });
    });

		function enabans()
		{
        var select = document.getElementById("ques").value;
        var answerField = document.getElementById("answer");
       // alert(select);
        if (!select) {
            answerField.disabled = true;
        } else {
            answerField.disabled = false;
        }

        }
      
    var password = document.getElementById("password")
    , confirm_password = document.getElementById("confirm_password");

    function validatePassword(){
        if(password.value != confirm_password.value) {
            confirm_password.setCustomValidity("Passwords don't match");
        } else {
            confirm_password.setCustomValidity('');
        }
    }

    password.onchange = validatePassword;
    confirm_password.onkeyup = validatePassword;


</script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
<div class="container">
<a class="navbar-brand" href="index-2.html"><span>CURIFY</span>ME</a>
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
<span class="oi oi-menu"></span> Menu
</button>
<div class="collapse navbar-collapse" id="ftco-nav">
<ul class="navbar-nav ml-auto">
<li class="nav-item"><a href="/home" class="nav-link">Home</a></li>
<li class="nav-item"><a href="/about" class="nav-link">About</a></li>
<li class="nav-item active"><a href="/departments" class="nav-link">Departments</a></li>
<li class="nav-item"><a href="/doctor" class="nav-link">Doctors</a></li>
<li class="nav-item"><a href="blog.html" class="nav-link">Blog</a></li>
<li class="nav-item"><a href="/contact" class="nav-link">Contact</a></li>
<li class="nav-item cta"><a href="/addappointment" class="nav-link" /*data-toggle="modal" data-target="#modalAppointment"*/><span>Make an Appointment</span></a></li>
</ul>
</div>
</div>
</nav>

<div class="hero-wrap" style="background-image: url('./front/images/registrationc:\Users\HP\Pictures\appointment.jpg.jpg'); background-attachment:fixed;">
<div class="overlay"></div>
<div class="container">
<div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
<div class="col-md-8 ftco-animate text-center">
<p class="breadcrumbs"><span class="mr-2"><a href="/home">Home</a></span> <span>Registration</span></p>
<h1 class="mb-3 bread">Registration</h1>
</div>
</div>
</div>
</div>

<form action="/addregi" method="POST" enctype="multipart/form-data">
{{!! csrf_field() !!}}
<div class="row register form">
    <div class="form-group" id="d1" style="padding-left: 400px; padding-top: 13 px;">
        
        <div class="form-group">   
            <label for="First Name">First Name:</label>
            <input type="text" class="form-control" placeholder="Enter Your First Name" name="firstname" id="firstname" value="{{ old('firstname') }}" required />
        </div>
        
        <div class="form-group">
            <label for="last Name">Last Name:</label>
            <input type="text" style="width: 350px;" class="form-control" placeholder="Enter Your Last Name" name="lastname" id="lastname" value="{{ old('lastname') }}" required />
        </div>
        
        <div class="form-group">
            <label for="dob">Date Of Birth:</label>
            <input type="date" style="width: 350px;" placeholder="Date of Birth" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required/>
        </div>

        <div class="form-group">
             <label for="State">State:</label>
             <select class="form-control" style="width: 350px;" id="state">
				<option class="hidden" selected disabled>Select State</option>
             </select>
        </div>
    

        <div class="form-group">
            <label for="Address1">Address Line 1:</label>
            <input type="string" style="width: 350px;" class="form-control" name="address_line_1" id="address_line_1" placeholder="House no/flat no/society name" value="{{ old('address_line_1') }}" required/>
        </div>
        
        <div class="form-group">
            <label for="Landmark">Landmark:</label>
            <input type="text" style="width: 350px;" class="form-control" placeholder="Enter Landmark" id="landmark" name="landmark" value="{{ old('landmark') }}">
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="email" style="width: 350px;" class="form-control" name="email_id" id="email_id" placeholder="Your Email Address" value="{{ old('email_id') }}" required/>
        </div>

        <div class="form-group">
            <label for="Mobileno">Mobile No:</label>
            <input type="tel" style="width: 350px;" class="form-control"  maxlength="10" minlength="10" placeholder="Enter your mobileno" id="mobileno" name="mobileno" value="{{ old('landlineno') }}" required />
        </div>

        <div class="form-group">
            <label for="Alternate Mobile">Alternate Mobile No:</label>
            <input type="tel" style="width: 350px;" class="form-control" maxlength="10"  minlength="10" placeholder="Enter your alternate mobile no" id="alternate_mobile" name="alternate_mobile" value="{{ old('alternate_mobile') }}"/>
        </div>

        <div class="form-group">
        <label for="Security Answer">Security Question:</label>
            <select class="form-control" style="width: 350px;" id="ques" name="ques" onchange="enabans();" value="{{ old('ques_id') }}" required>
                <option class="hidden" selected disabled>Please select your Security Question</option>
                @foreach($ques as $member)
				<option value="{{$member->ques_id}}">{{$member->question}}</option>	
				@endforeach
            </select>
        </div> 
        <div class="form-group">
    		 <label for="Password">Password:</label>
       		 <input type="password" style="width: 350px;" class="form-control"placeholder="Enter Password" id="password" name="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" title="Password must contain at least 8 characters, including at least one number, one uppercase letter, one lowercase letter, and one special character." required>
        </div>
        

        <div class="form-group">
             <input type="submit" value="next" class="btn btn-primary py-3 px-5">
        </div>

    </div>
    <div class="form-group" id="d1" style="padding-left: 100px;">
        
        <div class="form-group">
            <label for="middle Name">Middle Name:</label>
            <input type="text" style="width: 350px;" class="form-control" placeholder="Enter Your Middle Name" name="middlename" id="middlename" value="{{ old('middlename') }}" />
        </div> 

        <div class="form-group">
            <label for="Gender">Gender:</label> <br>       
            <input type="radio" name="gender" value="m" checked />
            <span> Male </span>&nbsp;&nbsp; 
            <input type="radio" name="gender" value="f"/>
            <span> Female </span>&nbsp;&nbsp; 
            <input type="radio" name="gender" value="o"/>
            <span> Others </span>
        </div>

        <div class="form-group">
        <label for="user_image">User Image:</label>
        <input type="file" name="user_image" id="user_image"  value="{{ old('user_image') }}"  required>
        </div>

        <div class="form-group">
             <label for="Country">Country:</label>
             <select class="form-control" style="width: 350px;" id="country">
				<option class="hidden" selected disabled>Select Country</option>
				@foreach($coun as $member)
				<option value="{{$member->country_id}}">{{$member->country_name}}</option>	
				@endforeach
			</select>
             </div>

        <div class="form-group">
             <label for="City">City:</label>
             <select class="form-control" style="width: 350px;" id="city" name="city">
				<option class="hidden" selected disabled>Select City</option>
               
            </select>
            </div>

        <div class="form-group">
            <label for="Address2">Address Line 2:</label>
            <input type="string" style="width: 350px;" class="form-control" name="address_line_2" id="address_line_2" placeholder="Area name/street name" value="{{ old('address_line_2') }}" />
        </div>
        
        <div class="form-group">
            <label for="Pincode">Pincode:</label>
            <input type="text" style="width: 350px;" class="form-control" maxlength="6" pattern="[0-9]{6}" minlength="6" placeholder= "Enter Pincode" id="pincode" name="pincode" value="{{ old('pincode') }}" required />
        </div>
        
        <div class="form-group">
            <label for="Landlineno">Landline No:</label>
            <input type="text" style="width: 350px;" class="form-control" pattern="[0-9]{10}" maxlength="10" minlength="10" placeholder="Enter your landlineno" id="landlineno" name="landlineno" value="{{ old('landlineno') }}" />
        </div>

        <div class="form-group">
            <label for="blood group">Blood Group:</label>
            <input type="text" style="width: 350px;" class="form-control" placeholder="Enter your blood group" id="blood_group" name="blood_group" value="{{ old('blood_group') }}"/>
        </div>

        <div class="form-group">
            <label for="Alternate Email">Alternate Email:</label>
            <input type="email" style="width: 350px;" class="form-control" placeholder="Enter your alternate email" id="alternate_email" name="alternate_email" value="{{ old('alternate_email') }}"/>
        </div>
        
        <div class="form-group">
            <label for="Answer">Answer:</label>
            <input type="text" style="width: 350px;" class="form-control" placeholder="Enter Your Answer" id="answer" name="answer" value="{{ old('answer') }}" disabled required/>
        </div> 

        <div class="form-group">
            <label for="confirm Password">Confirm Password:</label>
      		<input type="password" style="width: 350px;" class="form-control" placeholder="Enter Confirm Password" id="confirm_password" name="confirm_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" title="Password must match the original password." required>
		</div>

    </div>
</div>


</form>
<script src="{{URL::asset('./front/js/jquery.min.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery-migrate-3.0.1.min.js')}}"></script>
<script src="{{URL::asset('./front/js/popper.min1.js')}}"></script>
<script src="{{URL::asset('./front/js/bootstrap.min1.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery.easing.1.3.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery.waypoints.min.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery.stellar.min.js')}}"></script>
<script src="{{URL::asset('./front/js/owl.carousel.min.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery.magnific-popup.min.js')}}"></script>
<script src="{{URL::asset('./front/js/aos.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery.animateNumber.min.js')}}"></script>
<script src="{{URL::asset('./front/js/bootstrap-datepicker.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery.timepicker.min.js')}}"></script>
<script src="{{URL::asset('./front/js/scrollax.min.js')}}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&amp;sensor=false"></script>
<script src="{{URL::asset('./front/js/google-map.js')}}"></script>
<script src="{{URL::asset('./front/js/main.js')}}"></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-23581568-13');
</script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/v84a3a4012de94ce1a686ba8c167c359c1696973893317" integrity="sha512-euoFGowhlaLqXsPWQ48qSkBSCFs3DPRyiwVu3FjR96cMPx+Fr+gpWRhIafcHwqwCqWS42RZhIudOvEI+Ckf6MA==" data-cf-beacon='{"rayId":"858e97d43af81794","b":1,"version":"2024.2.1","token":"cd0b4b3a733644fc843ef0b185f98241"}' crossorigin="anonymous"></script>
</body>


</html>