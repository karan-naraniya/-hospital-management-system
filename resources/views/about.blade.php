<!DOCTYPE html>
<html lang="en">


<head>
<title>Curify Me</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,700" rel="stylesheet">
<link rel="stylesheet" href="{{URL::asset('./front/css/open-iconic-bootstrap.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/animate1.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/owl.carousel.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/owl.theme.default.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/magnific-popup.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/aos.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/ionicons.min.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/bootstrap-datepicker.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/jquery.timepicker.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/flaticon.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/icomoon.css')}}">
<link rel="stylesheet" href="{{URL::asset('./front/css/style1.css')}}">
<script nonce="36544d89-f6f4-44f4-8ec6-259c11aec6db">try{(function(w,d){!function(j,k,l,m){j[l]=j[l]||{};j[l].executed=[];j.zaraz={deferred:[],listeners:[]};j.zaraz.q=[];j.zaraz._f=function(n){return async function(){var o=Array.prototype.slice.call(arguments);j.zaraz.q.push({m:n,a:o})}};for(const p of["track","set","debug"])j.zaraz[p]=j.zaraz._f(p);j.zaraz.init=()=>{var q=k.getElementsByTagName(m)[0],r=k.createElement(m),s=k.getElementsByTagName("title")[0];s&&(j[l].t=k.getElementsByTagName("title")[0].text);j[l].x=Math.random();j[l].w=j.screen.width;j[l].h=j.screen.height;j[l].j=j.innerHeight;j[l].e=j.innerWidth;j[l].l=j.location.href;j[l].r=k.referrer;j[l].k=j.screen.colorDepth;j[l].n=k.characterSet;j[l].o=(new Date).getTimezoneOffset();if(j.dataLayer)for(const w of Object.entries(Object.entries(dataLayer).reduce(((x,y)=>({...x[1],...y[1]})),{})))zaraz.set(w[0],w[1],{scope:"page"});j[l].q=[];for(;j.zaraz.q.length;){const z=j.zaraz.q.shift();j[l].q.push(z)}r.defer=!0;for(const A of[localStorage,sessionStorage])Object.keys(A||{}).filter((C=>C.startsWith("_zaraz_"))).forEach((B=>{try{j[l]["z_"+B.slice(7)]=JSON.parse(A.getItem(B))}catch{j[l]["z_"+B.slice(7)]=A.getItem(B)}}));r.referrerPolicy="origin";r.src="../../cdn-cgi/zaraz/sd0d9.js?z="+btoa(encodeURIComponent(JSON.stringify(j[l])));q.parentNode.insertBefore(r,q)};["complete","interactive"].includes(k.readyState)?zaraz.init():j.addEventListener("DOMContentLoaded",zaraz.init)}(w,d,"zarazData","script");})(window,document)}catch(e){throw fetch("/cdn-cgi/zaraz/t"),e;};</script></head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
<div class="container">
<a class="navbar-brand" href="/home"><i class="flaticon-pharmacy"></i><span>Curify</span>Me</a>
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
<span class="oi oi-menu"></span> Menu
</button>
<div class="collapse navbar-collapse" id="ftco-nav">
<ul class="navbar-nav ml-auto">
<li class="nav-item"><a href="/home" class="nav-link">Home</a></li>
<li class="nav-item active"><a href="/about" class="nav-link">About</a></li>
<li class="nav-item"><a href="/departments" class="nav-link">Departments</a></li>
<li class="nav-item"><a href="/doctor" class="nav-link">Doctors</a></li>
<li class="nav-item"><a href="/contact" class="nav-link">Contact</a></li>
<li class="nav-item cta"><a href="/addappointment" class="nav-link" data-toggle="modal" data-target="#modalAppointment"><span>Make an Appointment</span></a></li>
</ul>
</div>
</div>
</nav>

<div class="hero-wrap" style="background-image: url('./front/images/about1.jpg'); background-attachment:fixed;">
<div class="overlay"></div>
<div class="container">
<div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
<div class="col-md-8 ftco-animate text-center">
<p class="breadcrumbs"><span class="mr-2"><a href="/home">Home</a></span> <span>About</span></p>
<h1 class="mb-3 bread">About Us</h1>
</div>
</div>
</div>
</div>
<section class="ftco-section-2">
<div class="container-fluid d-flex">
<div class="section-2-blocks-wrapper row no-gutters">
<div class="img col-sm-12 col-lg-6" style="background-image: url('./front/images/about.jpg');">
<a href="{{URL::asset('./images/video1.mp4')}}" class="button popup-vimeo"><span class="ion-ios-play"></span></a>
</div>
<div class="text col-lg-6 ftco-animate">
<div class="text-inner align-self-start">
<h3>Welcome to Curify Me</h3>
<p>Personalized Care Focus: Emphasizes the dedication to each patient’s health and comfort, ensuring they feel prioritized and valued.</p>
<p>Health Partnership: Stresses the relationship between the hospital and the patient as partners in the journey toward better health, highlighting a collaborative approach.</p>
<p>Healing Environment: Conveys the hospital as a place of healing and safety, focusing on well-being and the therapeutic aspect of the environment.</p>
<p>Expertise and Empathy: Highlights the combination of professional medical expertise and empathetic patient care, reassuring patients of high-quality and compassionate service.</p>
<p>Community and Family: Positions the hospital as a community or family, aiming to make patients feel supported and at ease within a caring network.</p>
</div>
</div>
</div>
</div>
</section>

<footer class="ftco-footer ftco-bg-dark ftco-section img" style="background-image: url('./front/images/bg_5.jpg');">
<div class="overlay"></div>
<div class="container">
<div class="row mb-5">
<div class="col-md">
<div class="ftco-footer-widget mb-4">
<h2 class="ftco-heading-2">Curify Me</h2>
<ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
<li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
<li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
<li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
</ul>
</div>
</div>
<div class="col-md">
<div class="ftco-footer-widget mb-4 ml-md-5">
<h2 class="ftco-heading-2">Information</h2>
<ul class="list-unstyled">
<li><a href="#" class="py-2 d-block">Appointments</a></li>
<li><a href="#" class="py-2 d-block">Our Specialties</a></li>
<li><a href="/helpandsupport" class="py-2 d-block">Why Choose us</a></li>
<li><a href="/ourservices" class="py-2 d-block">Our Services</a></li>
<li><a href="/healthtips" class="py-2 d-block">health Tips</a></li>
</ul>
</div>
</div>
<div class="col-md">
<div class="ftco-footer-widget mb-4">
<h2 class="ftco-heading-2">Site Links</h2>
<ul class="list-unstyled">
<li><a href="/home" class="py-2 d-block">Home</a></li>
<li><a href="/about" class="py-2 d-block">About</a></li>
<li><a href="/departments" class="py-2 d-block">Departments</a></li>
<li><a href="/doctor1" class="py-2 d-block">Doctors</a></li>
<li><a href="/blog" class="py-2 d-block">Blog</a></li>
<li><a href="/contact" class="py-2 d-block">Contact</a></li>
</ul>
</div>
</div>
</div>
</footer>

<div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" /><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" /></svg></div>

<div class="modal fade" id="modalAppointment" tabindex="-1" role="dialog" aria-labelledby="modalAppointmentLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="modalAppointmentLabel">Appointment</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
<form action="#">
<div class="form-group">
<label for="appointment_name" class="text-black">Full Name</label>
<input type="text" class="form-control" id="appointment_name">
</div>
<div class="form-group">
<label for="appointment_email" class="text-black">Email</label>
<input type="text" class="form-control" id="appointment_email">
</div>
<div class="row">
<div class="col-md-6">
<div class="form-group">
<label for="appointment_date" class="text-black">Date</label>
<input type="text" class="form-control" id="appointment_date">
</div>
</div>
<div class="col-md-6">
<div class="form-group">
<label for="appointment_time" class="text-black">Time</label>
<input type="text" class="form-control" id="appointment_time">
</div>
</div>
</div>
<div class="form-group">
<label for="appointment_message" class="text-black">Message</label>
<textarea name id="appointment_message" class="form-control" cols="30" rows="10"></textarea>
</div>
<div class="form-group">
<input type="submit" value="Send Message" class="btn btn-primary">
</div>
</form>
</div>
</div>
</div>
</div>
<script src="{{URL::asset('./front/js/jquery.min.js')}}"></script>
<script src="{{URL::asset('./front/js/jquery-migrate-3.0.1.min.js')}}"></script>
<script src="{{URL::asset('./front/js/popper.min.js')}}"></script>
<script src="{{URL::asset('./front/js/bootstrap1.min.js')}}"></script>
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
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/v84a3a4012de94ce1a686ba8c167c359c1696973893317" integrity="sha512-euoFGowhlaLqXsPWQ48qSkBSCFs3DPRyiwVu3FjR96cMPx+Fr+gpWRhIafcHwqwCqWS42RZhIudOvEI+Ckf6MA==" data-cf-beacon='{"rayId":"858e97c44cff3965","b":1,"version":"2024.2.1","token":"cd0b4b3a733644fc843ef0b185f98241"}' crossorigin="anonymous"></script>
</body>


</html>