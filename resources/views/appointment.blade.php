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



<script>
	
    $(document).ready(function() {
        $('#hospital').change(function() {
			
			//console.log(jQuery.fn.jquery);
            var hospitalId = $(this).val(); 
			
             // Move alert here after hospitalId is defined
			
            $.get('/appointment/' + hospitalId, function(data) {
                $('#department').empty();
                $.each(data, function(index, department) {
                    $('#department').append('<option value="' + department.department_id + '">' + department.department_name + '</option>');
                });
            });
        });
    });



$(document).ready(function() {

    $('#department').change(function() {
        
        //console.log(jQuery.fn.jquery);
        var hospitalId = 1; 
        var departmentId = $(this).val(); 
        
         // Move alert here after hospitalId is defined
        alert(departmentId);
        $.get('/appointment/' + hospitalId + '/' + departmentId , function(data) {
            $('#doctor').empty();
            if (data.length > 0) {
            $.each(data, function(index, doctor) {
                $('#doctor').append('<option value="' + doctor.doc_id + '">' + doctor.doctor_name + '</option>');
            });
        } else {
            console.log('No doctors found for the selected department.');
        }
    }).fail(function() {
        console.error('Failed to fetch doctors.');

        });
    });
});

// Assuming you have jQuery included in your project for simplicity

// Assuming you have select elements for appointment date and doctor with IDs 'appointment_date' and 'doctor'
$(document).ready(function() {
    $('#appointment_date, #doctor').change(function() {
        var hospitalId = 1; // Replace with actual hospital ID
        var departmentId = 1; // Replace with actual department ID
        var doctorId = $('#doctor').val();
        var selectedDate = $('#appointment_date').val();
       //dd("called");
       $.ajax({
            url: '/appointment/' + hospitalId + '/' + departmentId + '/' + doctorId + '/' + appointmentDate,
            method: 'GET',
            data: {
                appointment_date: selectedDate
            },
            success: function(response) {
                // Assuming you have a select element for time slots with ID 'time_slots'
       console.log("hiii");

                var timeSlotsSelect = $('#time_slot');
                timeSlotsSelect.empty(); // Clear existing options

                // Populate time slots dropdown
                $.each(response.time_slots, function(index, timeSlot) {
                    timeSlotsSelect.append($('<option>', {
                        value: timeSlot,
                        text: timeSlot
                    }));
                });
            },
            error: function(xhr, status, error) {
               // console.error('Error:', error);
                // Handle error if necessary
            }
        });
    });
});


//timeslots
// JavaScript to fetch available time slots
//document.getElementById('doctor').addEventListener('change', function() {
  //  fetchTimeSlots();
//});

document.getElementById('appointmentDate').addEventListener('change', function() {
    fetchTimeSlots();
});

function fetchTimeSlots() {
    var doctorId = document.getElementById('doctor').value;
    var appointmentDate = document.getElementById('appointment_date').value;

    fetch('/appointment/' + hospitalId + '/' + departmentId +'/'+ doctorId/* + '/' + appointmentDate*/)
        .then(response => response.json())
        .then(data => {
            var timeSlotsSelect = document.getElementById('time_slot');
            timeSlotsSelect.innerHTML = '';

            data.available_slots.forEach(slot => {
                var option = document.createElement('option');
                option.text = slot;
                timeSlotsSelect.add(option);
            });
        })
        .catch(error => console.error('Error:', error));
}


/*
$('#doctor').change(function() {
    var hospitalId = 1; 
        var departmentId =1;
var doctorId = $(this).val();
$.get('/appointment/' + hospitalId + '/' + departmentId +'/'+ doctorId, function(data) {
    // Clear existing time slots and populate with new ones
    $('#time_slot').empty();
    $.each(data, function(index, timeSlot) {
        $('#time_slot').append($('<option>', {
            value: timeSlot,
            text: timeSlot
        }));
    });
});
});*/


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

<div class="hero-wrap" style="background-image: url('./front/images/appointment .jpg'); background-attachment:fixed;">
<div class="overlay"></div>
<div class="container">
<div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
<div class="col-md-8 ftco-animate text-center">
<p class="breadcrumbs"><span class="mr-2"><a href="/home">Home</a></span> <span>Add Appointment</span></p>
<h1 class="mb-3 bread">Add Appointment</h1>
</div>
</div>
</div>
</div>

<form action="/addappointmentdetails" method="post" enctype="multipart/form-data">>
@csrf
<div class="row register form">
    <div class="col-md-6" id="d1" style="padding-left: 400px; padding-top: 13 px;">
        
    <div class="form-group">   
            <label for="Patient name">Patient's Name:</label>
            <input type="text" style="width: 350px;" class="form-control" placeholder="Enter Patient's name" name="patient_name" id="patient_name" value="{{ old('patient_id') }}" required />
        </div>

        <div class="form-group">
			<label for="hospital">Hospital</label>
			<select style="width: 350px;" class="form-control" id="hospital" name="hospital">
			<option>Select Hospital</option>
            @foreach($hos as $member)
				<option value="{{$member->hospital_id}}">{{$member->fullname}}</option>										
			@endforeach
				</select>
		</div>
        <div class="form-group">
            <label for="doctor-name">Doctor Name</label>
                <select style="width: 350px;" class="form-control" id="doctor" name="doctor">
                    <option>Select doctor</option>
        
            </select>
        </div> 
        <div class="form-group">
            <label for="time-slot">Time Slot</label>
            <select class="form-control" id="time_slot" name="time_slot">
            <option>Select Time Slot</option>
            
            <option value="10AM-11AM">10AM-11AM</option>
		    <option value="11AM-12PM">11AM-12pm</option>
			<option value="12PM-01PM">12PM-01PM</option>
            <option value="2PM-3PM">2PM-3PM</option>
			<option value="3PM-4PM">3PM-4PM</option>
			<option value="4PM-5PM">4PM-5PM</option>
			<option value="6PM-7PM">6PM-7PM</option>
			<option value="7PM-8PM">7PM-8PM</option>
			<option value="8PM-9PM">8PM-9PM</option>
            </select>
		</div>

        <div class="form-group">
             <input type="submit" value="Submit" class="btn btn-primary py-3 px-5">
        </div>

    </div>
    <div class="col-md-6" id="d1" style="padding-left: 100px;">
   
        
        <div class="form-group">
		<label for="department">Department</label>
		    <select style="width: 350px;" class="form-control" id="department" name="department">
			    <option>Select department</option>
									
			</select>
		</div>
        <div class="form-group">
            <label for="appointment date">Appointment Date:</label>
            <input type="date" style="width: 350px;" placeholder="Enter Appointment Date" class="form-control" id="appointment" name="appointment" value="{{ old('appointment_date') }}" required/>
        </div>
       
        <div class="form-group">
            <label for="problem">Problem</label>
            <textarea style="width: 350px;" placeholder="Problem" class="form-control" id="problem" rows="3"></textarea>
        </div>
        <!--<div class="form-group">
        <label for="problem">Select Payment Mode:</label>
        <input type="radio" id="upi" name="payment_mode" value="upi">
        </div>

        <div class="form-group">
        <label for="upi_id">UPI ID</label>
    <input type="text" id="upi_id" name="upi_id" required>
    </div>-->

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