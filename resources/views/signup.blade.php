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
<script nonce="e9eff103-1f0d-4b4b-9c0e-f7f09f6acc8f">
try{
  (function(w,d){!function(j,k,l,m){j[l]=j[l]||{};j[l].executed=[];j.zaraz={deferred:[],listeners:[]};j.zaraz.q=[];j.zaraz._f=function(n){return async function(){var o=Array.prototype.slice.call(arguments);j.zaraz.q.push({m:n,a:o})}};for(const p of["track","set","debug"])j.zaraz[p]=j.zaraz._f(p);j.zaraz.init=()=>{var q=k.getElementsByTagName(m)[0],r=k.createElement(m),s=k.getElementsByTagName("title")[0];s&&(j[l].t=k.getElementsByTagName("title")[0].text);j[l].x=Math.random();j[l].w=j.screen.width;j[l].h=j.screen.height;j[l].j=j.innerHeight;j[l].e=j.innerWidth;j[l].l=j.location.href;j[l].r=k.referrer;j[l].k=j.screen.colorDepth;j[l].n=k.characterSet;j[l].o=(new Date).getTimezoneOffset();if(j.dataLayer)for(const w of Object.entries(Object.entries(dataLayer).reduce(((x,y)=>({...x[1],...y[1]})),{})))zaraz.set(w[0],w[1],{scope:"page"});j[l].q=[];for(;j.zaraz.q.length;){const z=j.zaraz.q.shift();j[l].q.push(z)}r.defer=!0;for(const A of[localStorage,sessionStorage])Object.keys(A||{}).filter((C=>C.startsWith("_zaraz_"))).forEach((B=>{try{j[l]["z_"+B.slice(7)]=JSON.parse(A.getItem(B))}catch{j[l]["z_"+B.slice(7)]=A.getItem(B)}}));r.referrerPolicy="origin";r.src="../../cdn-cgi/zaraz/sd0d9.js?z="+btoa(encodeURIComponent(JSON.stringify(j[l])));q.parentNode.insertBefore(r,q)};["complete","interactive"].includes(k.readyState)?zaraz.init():j.addEventListener("DOMContentLoaded",zaraz.init)}(w,d,"zarazData","script");})(window,document)}catch(e){throw fetch("/cdn-cgi/zaraz/t"),e;};
</script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
<div class="container">
<a class="navbar-brand" href="index-2.html"><i class="flaticon-pharmacy"></i><span>Re</span>Medic</a>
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

<div class="hero-wrap" style="background-image: url('./front/images/bg_6.jpg'); background-attachment:fixed;">
<div class="overlay"></div>
<div class="container">
<div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
<div class="col-md-8 ftco-animate text-center">
<p class="breadcrumbs"><span class="mr-2"><a href="/home">Home</a></span> <span>Sign up</span></p>
<h1 class="mb-3 bread">Sign up</h1>
</div>
</div>
</div>
</div>
<div class="wrapper" style="align:center;">
		<!-- Page Content -->
		<div id="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-sm-6 auth-box">
						<div class="proclinic-box-shadow">
							<!-- Page Title -->
							<h3 class="widget-title">Sign Up</h3>
							<!-- /Page Title -->

							<!-- Form -->
							<form class="widget-form" action="/login">
								<div class="form-group row">
									<div class="col-sm-12">
                                    <label for="Email">Email:</label>
										<input type="email" placeholder="Email" name="email" class="form-control" required="" data-validation="email" data-validation-has-keyup-event="true">
									</div>
								</div>
								
								<div class="form-group row">
									<div class="col-sm-12">
                                    <label for="User Name">User Name:</label>
										<input name="user" placeholder="Username" class="form-control" required="" data-validation="length alphanumeric" data-validation-length="3-12"
										 data-validation-error-msg="User name has to be an alphanumeric value (3-12 chars)" data-validation-has-keyup-event="true" required/>
									</div>
								</div>
								
								<div class="form-group row">
									<div class="col-sm-12">
                                    <label for="Password">Password:</label>
										<input type="password" placeholder="Password" name="pass_confirmation" class="form-control" data-validation="strength" data-validation-strength="2"
										 data-validation-has-keyup-event="true" required/>
									</div>
								</div>
								
								<div class="form-group row">
									<div class="col-sm-12">
                                    <label for="Confirm Password">Confirm Password:</label>
										<input type="password" placeholder="Confirm Password" name="pass_confirmation" class="form-control" data-validation="strength"
										 data-validation-strength="2" data-validation-has-keyup-event="true" required/>
									</div>
								</div>
								<div class="form-check row">
									<div class="col-sm-12 text-left">
										<div class="custom-control custom-checkbox">
											<input class="custom-control-input" type="checkbox" id="ex-check-2">
											<label class="custom-control-label" for="ex-check-2">I agree to Terms & Conditions</label>
										</div>
									</div>
								</div>
								<!-- Button -->
								<div class="button-btn-block">
									<button type="button" class="btn btn-primary btn-lg btn-block">Sign Up</button>
								</div>
								<!-- /Button -->
								<!-- Linsk -->
								<div class="auth-footer-text">
									<small>Alredy Sign Up,
										<a href="/login">Login</a> Here</small>
								</div>
								<!-- /Links -->
							</form>
							<!-- /Form -->
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Page Content -->
	</div>
	<!-- Jquery Library-->



<script src="{{URL::asset('./front/js/jquery.min.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery-migrate-3.0.1.min.js')}}"></script>
<script src="{{URL::asset('./front/js/popper.minh.js')}}"></script>
<script src="{{URL::asset('./front/js/bootstrap.minh.js')}}"></script>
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
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/v84a3a4012de94ce1a686ba8c167c359c1696973893317" integrity="sha512-euoFGowhlaLqXsPWQ48qSkBSCFs3DPRyiwVu3FjR96cMPx+Fr+gpWRhIafcHwqwCqWS42RZhIudOvEI+Ckf6MA==" data-cf-beacon='{"rayId":"858e98f048291794","b":1,"version":"2024.2.1","token":"cd0b4b3a733644fc843ef0b185f98241"}' crossorigin="anonymous"></script>
</body>

</html>