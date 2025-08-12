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
								<a href="/hospitalregister"> Add Hospital</a>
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
					<h3 class="block-title">Hospital Registeration</h3>
				</div>
				<div class="col-md-6">
					<ol class="breadcrumb">						
						<li class="breadcrumb-item">
							<a href="/">
								
							</a>
                        </li>
                        <li class="breadcrumb-item">Registeration</li>
						<li class="breadcrumb-item active">Add Hospital</li>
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
							<h3 class="widget-title">Hospital Registeration</h3>
							<form action="/addhospital" method="GET" id="hospitalregister">
								
								<div class="form-row">
									<div class="form-group col-md-6">
										<label for="hospital name">Hospital Fullname</label>
										<input type="text" class="form-control" placeholder="Enter Hospital Fullname" id="fullname" name="fullname" value="{{old('fullname')}}" required>
									</div>
                                    <div class="form-group col-md-6">
										<label for="hospital license no">Hospital License No</label>
										<input type="text" class="form-control" placeholder="Enter Hospital License No" id="hospital_license_no" name="hospital_license_no" value="{{old('hospital_license_no')}}" required>
									</div>
                                    <div class="form-group col-md-6">
										<label for="estd year">Established Year</label>
										<input type="number" class="form-control" placeholder="Enter Established Year" id="estd_year" name="estd_year" min="1900" max="2100" value="{{old('estd_year')}}" required>
									</div>
                                    <div class="form-group col-md-6">
										<label for="mobileno">Mobile No</label>
										<input type="tel" class="form-control" pattern="[0-9]{10}" maxlength="10" minlength="10" placeholder="Enter Mobile No" id="mobileno" name="mobileno" value="{{old('mobileno')}}" required>
									</div>
									<div class="form-group col-md-6">
										<label for="landlineno">Landline No</label>
										<input type="tel" class="form-control" pattern="[0-9]{8,10}" maxlength="10" minlength="8" placeholder="Enter Landline No" id="landlineno" name="landlineno" value="{{old('landlineno')}}" required>
									</div>
									<div class="form-group col-md-6">
           								<label for="email">Email Address:</label>
										<input type="email" class="form-control" name="email_id" id="email_id" placeholder="Your Email Address" value="{{ old('email_id') }}" required/>
									</div>
									<div class="form-group col-md-6">
										<label for="Address line 1">Address line 1</label>
										<input type="text" class="form-control" placeholder="Enter Address line 1" id="address_line_1" name="address_line_1" value="{{old('address_line_1')}}" required>
									</div>
									<div class="form-group col-md-6">
										<label for="Address line 1">Address line 2</label>
										<input type="text" class="form-control" placeholder="Enter Address line 2" id="address_line_2" name="address_line_2" value="{{old('address_line_2')}}">
									</div>
									<div class="form-group col-md-6">
										<label for="Landmark">Landmark</label>
										<input type="text" class="form-control" placeholder="Enter Landmark" id="landmark" name="landmark" value="{{ old('landmark') }}">
									</div>

									<div class="form-group col-md-6">
										<label for="City">City</label>
										<select class="form-control" id="city" name="city" required>
											<option class="hidden" selected disabled>Select City</option>
											
										<option>Select City</option>
										@foreach($cities as $member)
										<option value="{{$member->city_id}}">{{$member->city_name}}</option>
										
										@endforeach
										
										</select>
									</div>
									<div class="form-group col-md-6">
										<label for="hospital type">Hospital Type</label>
										<select class="form-control" id="hospital_type" name="hospital_type" required>
											<option class="hidden" selected disabled>Select Hospital Type</option>
											
										
										@foreach($types as $member)

										<option value="{{$member->hospital_type_id}}">{{$member->hospital_type}}</option>
										
										@endforeach
										
										</select>
									</div>
									
									<div class="form-group col-md-6">
										<label for="verification_status">Verification status:</label>
										      
										<input type="radio" name="verification_status" value="Pending" checked />
										<span> Pending </span>&nbsp;&nbsp; 
										<input type="radio" name="verification_status" value="Verified"/>
										<span> Verified </span>&nbsp;&nbsp; 
										<input type="radio" name="verification_status" value="Declined"/>
										<span> Declined </span>
									</div>
																		
									<div class="form-group col-md-6 mb-3">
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
