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
	<link rel="stylesheet" href="{{URL::asset('./front/charts/css/morris.css')}}">
	<!-- jvectormap -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/jquery-jvectormap.css')}}">
	<link rel="stylesheet" href="{{URL::asset('./datatable/dataTables.bootstrap4.min.css')}}">

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
	<script src="{{URL::asset('./front/js/modernizr.min.js')}}"></script>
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
					 
						$('#city').append('<option value="' + city.city_id + '">' + city.city_name + '</option>');
					});
					// alert(city.city_id);
	
				});
			});
		});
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
    $('#userid').on('change', function() {
        var userId = $(this).val();
        $.get('/editdoctor/' + userId, function(response) {
            if (response.success) {
                var doctorData = response.doctorData;
                // Populate form fields with the fetched doctor data
                $('#firstname').val(doctorData.firstname);
                $('#lastname').val(doctorData.lastname);
                $('#email').val(doctorData.email);
                // Add more fields as needed
            } else {
                alert(response.message);
                // Clear form fields if user ID is invalid or not a doctor
                $('#firstname').val('');
                $('#lastname').val('');
                $('#email').val('');
                // Clear other form fields similarly
            }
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
	<!-- Color Changer -->
	<div class="theme-settings" id="switcher">
		<span class="theme-click">
			<span class="ti-settings"></span>
		</span>
		<span class="theme-color theme-default theme-active" data-color="green"></span>
		<span class="theme-color theme-blue" data-color="blue"></span>
		<span class="theme-color theme-red" data-color="red"></span>
		<span class="theme-color theme-violet" data-color="violet"></span>
		<span class="theme-color theme-yellow" data-color="yellow"></span>
	</div>
	<!-- /Color Changer -->
	<div class="wrapper">
		<!-- Sidebar -->
		<nav id="sidebar" class="proclinic-bg">
			<div class="sidebar-header">
				<a href="/"><img src="{{URL::asset('./front/images/logo1.png')}}" class="logo" alt="logo"></a></div>
			<ul class="list-unstyled components">
				<li>
					<a href="#nav-dashboard" data-toggle="collapse" aria-expanded="false">
						<span class="ti-home"></span> Dashboard
					</a>
					
				</li>
				<li>
					<a href="#nav-patients" data-toggle="collapse" aria-expanded="false">
						<span class="ti-wheelchair"></span> Patients
					</a>
					<ul class="collapse list-unstyled" id="nav-patients">
						
						<li>
							<a href="/patients">Patient Details</a>
						</li>
						
					</ul>
				</li>
				<li class="active">
					<a href="#nav-doctors" data-toggle="collapse" aria-expanded="true">
						<span class="ti-user"></span> Doctors
					</a>
					<ul class="collapse list-unstyled show" id="nav-doctors">
						<li>
							<a href="/adddoctor">Add Doctor</a>
						</li>
						<li>
							<a href="/doctors">Doctor Details</a>
						</li>
						
						<li>
							<a href="/editdoctor">Edit Doctor</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#nav-appointment" data-toggle="collapse" aria-expanded="false">
						<span class="ti-pencil-alt"></span> Appointments
					</a>
					<ul class="collapse list-unstyled" id="nav-appointment">
						
						<li>
							<a href="/appointments">Appointment Details</a>
						</li>
						
						
					</ul>
				</li>
				
				<!--	<li>
							<a href="#nav-rooms" data-toggle="collapse" aria-expanded="false">
								<span class="ti-key"></span> Room Allotments
							</a>
							<ul class="collapse list-unstyled" id="nav-rooms">
								
								<li>
									<a href="/rooms">Rooms Details</a>
								</li>
								
							</ul>
						</li>-->
				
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
							<div class="dropdown-menu proclinic-box-shadow2 notifications animated flipInY">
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
								<h5>John Willing</h5>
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
					<h3 class="block-title">Edit Doctor</h3>
				</div>
				<div class="col-md-6">
					<ol class="breadcrumb">						
						<li class="breadcrumb-item">
							<a href="/">
								<span class="ti-home"></span>
							</a>
                        </li>
                        <li class="breadcrumb-item">Doctors</li>
						<li class="breadcrumb-item active">Edit Doctor</li>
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
							<h3 class="widget-title">General Details</h3>
							<form action="{{ route('updatedoctor') }}" method="POST" enctype="multipart/form-data">
								@csrf
							<div class="form-row">
							<div class="form-group col-md-6">   
									<label for="User Id">User Id:</label>
									<input type="text" class="form-control" placeholder="Enter User Id" name="userid" id="userid" value="{{ old('user_id') }}" required />
								</div>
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
									<input type="text" class="form-control" placeholder="Enter Your user type" name="usertype" id="usertype" value="3" readonly/>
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
									<label for="dob">Date Of Birth:</label>
									<input type="date" placeholder="Date of Birth" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required/>
								</div>
								
								<div class="form-group col-md-6">
									<label for="Country">Country:</label>
									<select class="form-control"  id="country">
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
									<input type="tel" style="width: 350px;" class="form-control" pattern="[0-9]{10}" maxlength="10" minlength="10" placeholder="Enter your landlineno" id="landlineno" name="landlineno" value="{{ old('landlineno') }}" />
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
									<label for="user_image">User Image:</label>
									<input type="file" name="user_image" id="user_image"  value="{{ old('user_image') }}"  required>
								</div>							
							
								</div>
							
								
							</div>
						</div>	
							<div class="col-md-12">
								<div class="widget-area-2 proclinic-box-shadow">
									<h3 class="widget-title"> Details of Doctor</h3>
									
									<div class="form-row">
									<div class="form-group col-md-6">
										<label for="Start_Date">Start Date</label>
										<input type="date" placeholder="Start Date" class="form-control" id="start_date" name="start_date" value="{{old('start_date')}}">
									</div>
									<!--<div class="form-group col-md-6">
										<label for="End_Date">End Date</label>
										<input type="date" placeholder="End Date" class="form-control" id="enddate" name="end_date" value="{{old('end_date')}}">
									</div>-->
									
									<div class="form-group col-md-6">
										<label for="specialization">Specialization</label>
										<input type="text" placeholder="Specialization" class="form-control" id="speciality_name" name="speciality_name" value="{{old('speciality_name')}}">
									</div>									
									<div class="form-group col-md-6">
											<label for="doctor type">Doctor Type</label>
											<select class="form-control" id="doc_type" name="doc_type" value="{{old('doc_type')}}"> required>
												<option>Resident</option>
												<option>Visitor</option>
												<option>Trainee</option>
											</select>
										</div>
									
									<div class="form-group col-md-6">
										<label for="license no">License Number</label>
										<input type="text" placeholder="License Number" class="form-control" id="doc_license_no" name="doc_license_no" pattern="[A-Za-z]{2}\d{5}" title="License number format should be like MH12345" maxlength="7" minlength="7" value="{{old('doc_license_no')}}">
									</div>
									<div class="form-group col-md-6">
										<label for="follow up fees">Follow Up Fees</label>
										<input type="decimal" placeholder="Follow Up Fees" class="form-control" id="follow_up_fees" name="follow_up_fees" value="{{old('follow_up_fees')}}">
									</div>
									<div class="form-group col-md-6">
										<label for="fees in patient">Fees In Patient</label>
										<input type="decimal" placeholder="Fees In Patient" class="form-control" id="fees_in_patient" name="fees_in_patient" value="{{old('fees_in_patient')}}">
									</div>
									<div class="form-group col-md-6">
										<label for="fees out patient">Fees Out Patient</label>
										<input type="decimal" placeholder="Fees Out Patient" class="form-control" id="fees_out_patient" name="fees_out_patient" value="{{old('fees_out_patient')}}">
									</div>
                                    
									<div class="form-group col-md-6">
									<label for="Hospital Name">Hospital Name:</label>
									<select class="form-control" id="hospital" name="hospital" value="{{ old('hospital_id') }}" required>
										<option class="hidden" selected disabled>Select Hospital</option>
										@foreach($hospital as $member)
										<option value="{{$member->hospital_id}}">{{$member->fullname}}</option>	
										@endforeach
									</select>	</div>

									<div class="form-group col-md-6">
									<label for="Department Name">Department Name:</label>
									<select class="form-control" id="department" name="department" value="{{ old('department_id') }}" required>
										<option class="hidden" selected disabled>Select deparatment</option>
										
									</select>	</div>
																		
									
									<div class="form-group col-md-12 mb-6">
										<button type="submit" class="btn btn-primary btn-lg">Submit</button>
									</div>
								</div>
							</form>
							<!-- Alerts-->
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								<strong>Updated Successfully!</strong> Please Check in doctors list
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">×</span>
								</button>
							</div>
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
								<strong>Holy guacamole!</strong> You should check in on some of those fields below.
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">×</span>
								</button>
							</div>
							<!-- /Alerts-->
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


<!-- Mirrored from www.konnectplugins.com/proclinic/Vertical/edit-doctor.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 19 Jan 2024 08:57:01 GMT -->
</html>
