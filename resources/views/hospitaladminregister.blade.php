<!DOCTYPE html>
<html>


<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Curify Me</title>
	<!-- Fav  Icon Link -->
	<link rel="shortcut icon" type="image/png" href="{{URL::asset('./front/images/fav.png')}}">
	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/bootstrap.min.css')}}">
	<!-- themify icons CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/themify-icons.css')}}">
	<!-- Animations CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/animate.css')}}">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/styles.css')}}">
	<link rel="stylesheet" href="{{URL::asset('./front/css/red.css')}}" id="style_theme">
	<link rel="stylesheet" href="{{URL::asset('./front/css/responsive.css')}}">
	<!-- morris charts -->
	<link rel="stylesheet" href="{{URL::asset('./charts/morris.css')}}">
	<!-- jvectormap -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/jquery-jvectormap.css')}}">
	<link rel="stylesheet" href="{{URL::asset('./datatable/dataTables.bootstrap4.min.css')}}">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

	<script src="{{URL::asset('./front/js/modernizr.min.js')}}">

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
	<!-- Pre Loader -->
	<div class="loading">
		<div class="spinner">
			<div class="double-bounce1"></div>
			<div class="double-bounce2"></div>
		</div>
	</div>
	<!--/Pre Loader -->
	
	<div class="wrapper">
		<!-- Sidebar -->
		<nav id="sidebar" class="proclinic-bg">
			<div class="sidebar-header">
				<a href="/"><img src="{{URL::asset('./front/images/logo1.png')}}" class="logo" alt="logo"></a></div>
			<ul class="list-unstyled components">
				<li>
					<a href="/superadmindashboard">
					 Dashboard
					</a>
					
				</li>
				<li>
					<a href="#nav-patients" data-toggle="collapse" aria-expanded="false">
						Patients
					</a>
					<ul class="collapse list-unstyled" id="nav-patients">
						<li>
							<a href="/patients">All Patients</a>
						</li>
						<li>
							<a href="/aboutpatient">Patient Details</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#nav-doctors" data-toggle="collapse" aria-expanded="false">
						 Doctors
					</a>
					<ul class="collapse list-unstyled" id="nav-doctors">
						
						<li>
							<a href="/doctors">All Doctors</a>
						</li>
						<li>
							<a href="/aboutdoctor">Doctor Details</a>
						</li>
					</ul>
				</li>
				<li class="active">
					<a href="#nav-appointment" data-toggle="collapse" aria-expanded="true">
						Appointments
					</a>
					<ul class="collapse list-unstyled show" id="nav-appointment">
						
						<li>
							<a href="/appointments">All Appointments</a>
						</li>
						<li>
							<a href="/aboutappointment">Appointment Details</a>
						</li>
					</ul>
				</li>
				<li>
						<a href="#nav-payment" data-toggle="collapse" aria-expanded="false">
							Payments
						</a>
						<ul class="collapse list-unstyled" id="nav-payment">
							
							<li>
								<a href="/payments">All Payments</a>
							</li>
							<li>
								<a href="/aboutpayment">Payment Invoice</a>
							</li>
						</ul>
					</li>
					<li>
							<a href="#nav-rooms" data-toggle="collapse" aria-expanded="false">
								Room Allotments
							</a>
							<ul class="collapse list-unstyled" id="nav-rooms">
								
								<li>
									<a href="/rooms">All Rooms</a>
								</li>
								
							</ul>
					 </li>
					 <li>
							<a href="#nav-register" data-toggle="collapse" aria-expanded="false">
							Registeration
							</a>
						  <ul class="collapse list-unstyled" id="nav-register">
						  
							<li>
								<a href="/hospitalregister">Add Hospital</a>
							</li>
							<li>
								<a href="/register2">Add Hospital Admin</a>
							</li>
						  </ul>
					 </li>
				
		</nav>
		<!-- /Sidebar -->
		<!-- Page Content -->
		<div id="content">
			<!-- Top Navigation -->
			<nav class="navbar navbar-default">
				<div class="container-fluid">
					<div class="responsive-logo">
						<a href="/"><img src="{{URL::asset('./front/images/logo-dark.png')}}" class="logo" alt="logo"></a>
					</div>
					<ul class="nav">
						<li class="nav-item">
							<span class="ti-menu" id="sidebarCollapse"></span>
						</li>
						<li class="nav-item">
							<span title="Fullscreen" class="ti-fullscreen fullscreen"></span>
						</li>
						<li class="nav-item">
							<a  data-toggle="modal" data-target=".proclinic-modal-lg">
								<span class="ti-search"></span>
							</a>
							<div class="modal fade proclinic-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog modal-lorvens">
									<div class="modal-content proclinic-box-shadow2">
										<div class="modal-header">
											<h5 class="modal-title">Search Patient/Doctor:</h5>
											<span class="ti-close" data-dismiss="modal" aria-label="Close">
											</span>
										</div>
										<div class="modal-body">
											<form>
												<div class="form-group">
													<input type="text" class="form-control" id="search-term" placeholder="Type text here">
													<button type="button" class="btn btn-lorvens proclinic-bg">
														<span class="ti-location-arrow"></span> Search</button>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li class="nav-item">
							<a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
								<span class="ti-announcement"></span>
							</a>
							<div class="dropdown-menu proclinic-box-shadkow2 notifications animated flipInY">
								<h5>Notifications</h5>
								<a class="dropdown-item" href="#">
									<span class="ti-wheelchair"></span> New Patient Added</a>
								<a class="dropdown-item" href="#">
									<span class="ti-money"></span> Patient payment done</a>
								<a class="dropdown-item" href="#">
									<span class="ti-time"></span>Patient Appointment booked</a>
								<a class="dropdown-item" href="#">
									<span class="ti-wheelchair"></span> New Patient Added</a>
							</div>
						</li>
						<li class="nav-item">
							<a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
								<span class="ti-user"></span>
							</a>
							<div class="dropdown-menu proclinic-box-shadow2 profile animated flipInY">
								<h5>Super admin</h5>
								<a class="dropdown-item" href="#">
									<span class="ti-settings"></span> Settings</a>
								<a class="dropdown-item" href="#">
									<span class="ti-help-alt"></span> Help</a>
								<a class="dropdown-item" href="#">
									<span class="ti-power-off"></span> Logout</a>
							</div>
						</li>
					</ul>
				
				</div>
			</nav>
			<!-- /Top Navigation -->
			<!-- Breadcrumb -->
			<!-- Page Title -->
			<div class="row no-margin-padding">
				<div class="col-md-6">
					<h3 class="block-title">Hospital Admin Registeration</h3>
				</div>
				<div class="col-md-6">
					<ol class="breadcrumb">						
						<li class="breadcrumb-item">
							<a href="/">
								
							</a>
                        </li>
                        <li class="breadcrumb-item">Registeration</li>
						<li class="breadcrumb-item active">Add Hospital Admin</li>
					</ol>
				</div>
			</div>
			<!-- /Page Title -->

			<!-- /Breadcrumb -->
			<!-- Main Content -->
			<div class="container-fluid">

				<div class="row">
					<!-- Widget Item -->
					<div class="col-md-12">
						<div class="widget-area-2 proclinic-box-shadow">
							<h3 class="widget-title">Hospital Admin Registeration</h3>
							<form action="/addhospitaladmin" method="POST" enctype="multipart/form-data">
								@csrf
							 <div class="form-row">
								<div class="form-group col-md-6">   
									<label for="First Name">First Name:</label>
									<input type="text" class="form-control" placeholder="Enter Your First Name" name="firstname" id="firstname" value="{{ old('firstname') }}" required />
								</div>

								<div class="form-group col-md-6">
									<label for="middle Name">Middle Name:</label>
									<input type="text" class="form-control" placeholder="Enter Your Middle Name" name="middlename" id="middlename" value="{{ old('middlename') }}" />
								</div>
								
								<div class="form-group col-md-6">
									<label for="last Name">Last Name:</label>
									<input type="text" class="form-control" placeholder="Enter Your Last Name" name="lastname" id="lastname" value="{{ old('lastname') }}" required />
								</div>
								
								<div class="form-group col-md-6">
									<label for="User type">User Type:</label>
									<input type="text" class="form-control" placeholder="Enter Your User Type" name="usertype" id="usertype" value="2" readonly/>
								</div><!-- user type yaha hai yh btane ke liye hi input tag dala hai-->

								<div class="form-group col-md-6">
									<label for="Gender">Gender:</label> <br>       
									<input type="radio" name="gender" value="m" checked />
									<span> Male </span>&nbsp;&nbsp; 
									<input type="radio" name="gender" value="f"/>
									<span> Female </span>&nbsp;&nbsp; 
									<input type="radio" name="gender" value="o"/>
									<span> Others </span>
								</div>

								<div class="form-group col-md-6">
									<label for="Hospital Name">Hospital Name:</label>
									<select class="form-control" id="hospital" name="hospital" value="{{ old('hospital_id') }}" required>
										<option class="hidden" selected disabled>Select Hospital</option>
										@foreach($hospitals as $member)
										<option value="{{$member->hospital_id}}">{{$member->fullname}}</option>	
										@endforeach
									</select>
								</div>

								<div class="form-group col-md-6">
									<label for="dob">Date Of Birth:</label>
									<input type="date" placeholder="Date of Birth" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required/>
								</div>
								
								<div class="form-group col-md-6">
									<label for="Country">Country:</label>
									<select class="form-control"  id="country" name="country">
										<option class="hidden" selected disabled>Select Country</option>
										@foreach($country as $member)
										<option value="{{$member->country_id}}">{{$member->country_name}}</option>	
										@endforeach
										
									</select>
									</div>

								<div class="form-group col-md-6">
									<label for="State">State:</label>
									<select class="form-control"  id="state" name="state">
										<option class="hidden" selected disabled>Select State</option>
									</select>
								</div>
							
								<div class="form-group col-md-6">
									<label for="City">City:</label>
									<select class="form-control"  id="city" name="city">
										<option class="hidden" selected disabled>Select City</option>
									
									</select>
								</div>

								<div class="form-group col-md-6">
									<label for="Address1">Address Line 1:</label>
									<input type="string"  class="form-control" name="address_line_1" id="address_line_1" placeholder="House no/flat no/society name" value="{{ old('address_line_1') }}" required/>
								</div>
								
								<div class="form-group col-md-6">
									<label for="Address2">Address Line 2:</label>
									<input type="string"  class="form-control" name="address_line_2" id="address_line_2" placeholder="Area name/street name" value="{{ old('address_line_2') }}" />
								</div>

								<div class="form-group col-md-6">
									<label for="Landmark">Landmark:</label>
									<input type="text"  class="form-control" placeholder="Enter Landmark" id="landmark" name="landmark" value="{{ old('landmark') }}">
								</div>

								<div class="form-group col-md-6">
									<label for="Pincode">Pincode:</label>
									<input type="text"  class="form-control" maxlength="6" pattern="[0-9]{6}" minlength="6" placeholder= "Enter Pincode" id="pincode" name="pincode" value="{{ old('pincode') }}" required />
								</div>

								<div class="form-group col-md-6">
									<label for="email">Email Address:</label>
									<input type="email"  class="form-control" name="email_id" id="email_id" placeholder="Your Email Address" value="{{ old('email_id') }}" required/>
								</div>

								<div class="form-group col-md-6">
									<label for="Landlineno">Landline No:</label>
									<input type="number" class="form-control" pattern="[0-9]{8,10}" maxlength="10" minlength="8" placeholder="Enter your landlineno" id="landlineno" name="landlineno" value="{{ old('landlineno') }}" />
								</div>

								<div class="form-group col-md-6">
									<label for="Mobileno">Mobile No:</label>
									<input type="tel" class="form-control"  maxlength="10" minlength="10" placeholder="Enter your mobileno" id="mobileno" name="mobileno" value="{{ old('landlineno') }}" required />
								</div>

								<div class="form-group col-md-6">
									<label for="Alternate Mobile">Alternate Mobile No:</label>
									<input type="tel" class="form-control" maxlength="10"  minlength="10" placeholder="Enter your alternate mobile no" id="alternate_mobile" name="alternate_mobile" value="{{ old('alternate_mobile') }}"/>
								</div>

								<div class="form-group col-md-6">
									<label for="blood group">Blood Group:</label>
									<input type="text" class="form-control" placeholder="Enter your blood group" id="blood_group" name="blood_group" value="{{ old('blood_group') }}"/>
								</div>

								<div class="form-group col-md-6">
									<label for="Alternate Email">Alternate Email:</label>
									<input type="email"  class="form-control" placeholder="Enter your alternate email" id="alternate_email" name="alternate_email" value="{{ old('alternate_email') }}"/>
								</div>

								<div class="form-group col-md-6">
								<label for="Security Answer">Security Question:</label>
									<select class="form-control" id="ques" name="ques" onchange="enabans();" value="{{ old('ques_id') }}" required>
										<option class="hidden" selected disabled>Please select your Security Question</option>
										@foreach($ques as $member)
										<option value="{{$member->ques_id}}">{{$member->question}}</option>	
										@endforeach
									</select>
								</div> 

								<div class="form-group col-md-6">
									<label for="Answer">Answer:</label>
									<input type="text"  class="form-control" placeholder="Enter Your Answer" id="answer" name="answer" value="{{ old('answer') }}" disabled required/>
								</div>

								<div class="form-group col-md-6">
									<label for="Password">Password:</label>
									<input type="password"  class="form-control" placeholder="Enter Password" id="password" name="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" title="Password must contain at least 8 characters, including at least one number, one uppercase letter, one lowercase letter, and one special character." required>
								</div>			 

								<div class="form-group col-md-6">
									<label for="confirm Password">Confirm Password:</label>
									<input type="password"  class="form-control" placeholder="Enter Confirm Password" id="confirm_password" name="confirm_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" title="Password must match the original password." required>
								</div>
								<div class="form-group col-md-6">
									<label for="user_image">User Image:</label>
									<input type="file" name="user_image" id="user_image"  value="{{ old('user_image') }}"  required>
								</div>

								<div class="form-group col-md-6">
									<button type="submit" class="btn btn-primary btn-lg">Submit</button>
								</div>							
							
								</div>
							</form>
							
						</div>
					</div>
					<!-- /Widget Item -->
				</div>
			</div>
			<!-- /Main Content -->
		</div>
		<!-- /Page Content -->
	</div>
	<!-- Back to Top -->
	<a id="back-to-top" href="#" class="back-to-top">
		<span class="ti-angle-up"></span>
	</a>
	<!-- /Back to Top -->
	<!-- Jquery Library-->
	<script src="{{URL::asset('./front/js/jquery-3.2.1.min.js')}}"></script>
	<!-- Popper Library-->
	<script src="{{URL::asset('./front/js/popper.min.js')}}"></script>
	<!-- Bootstrap Library-->
    <script src="{{URL::asset('./front/js/bootstrap.min.js')}}"></script>
    
    <!-- Datatable  -->
	<script src="{{URL::asset('./datatable/jquery.dataTables.min.js')}}"></script>
	<script src="{{URL::asset('./datatable/dataTables.bootstrap4.min.js')}}"></script>
    
	<!-- Custom Script-->
	<script src="{{URL::asset('./front/js/custom.js')}}"></script>

</body>


</html>
