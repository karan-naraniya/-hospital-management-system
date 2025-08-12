<!DOCTYPE html>
<html>


<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>ProClinic-Bootstrap4 Hospital Admin</title>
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

	<script src="{{URL::asset('./front/js/modernizr.min.js')}}"></script>
	<style>
		#divcard,#divupi,#divcard1,#divupi1{
			display:none;
		}
	</style>
	<script>
		function paytype()
		{
			
			var id=document.getElementById('payment-type').value;
					
					if(id=="UPI")
					{
						document.getElementById('divupi').style.display = 'block';
						document.getElementById('divupi1').style.display = 'block';
						document.getElementById('divcard').style.display = 'none';
						document.getElementById('divcard1').style.display = 'none';
						document.getElementById('divcash').style.display = 'none';
						
					}
				    else if(id=="Card")
					{
						document.getElementById('divcard').style.display = 'block';
						document.getElementById('divcard1').style.display = 'block';
						document.getElementById('divupi').style.display = 'none';
						document.getElementById('divupi1').style.display = 'none';
						document.getElementById('divcash').style.display = 'none';
					}
					else
					{
						document.getElementById('divcash').style.display = 'block';
						document.getElementById('divcard1').style.display = 'none';
						document.getElementById('divcard').style.display = 'none';
						document.getElementById('divupi1').style.display = 'none';
					document.getElementById('divupi').style.display = 'none';
					}
		}
			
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
				<a href="/"><img src="{{URL::asset('./front/images/logo.png')}}" class="logo" alt="logo"></a></div>
			<ul class="list-unstyled components">
				<li>
					<a href="#nav-dashboard" data-toggle="collapse" aria-expanded="false">
						<span class="ti-home"></span> Dashboard
					</a>
					<ul class="collapse list-unstyled" id="nav-dashboard">
						<li>
							<a href="/">Vertical</a>
						</li>
						<li>
							<a href="https://www.konnectplugins.com/proclinic/Vertical-RTL/index.html">Vertical RTL</a>
						</li>
						<li>
							<a href="https://www.konnectplugins.com/proclinic/Horizontal/index.html">Horizantal</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#nav-patients" data-toggle="collapse" aria-expanded="false">
						<span class="ti-wheelchair"></span> Patients
					</a>
					<ul class="collapse list-unstyled" id="nav-patients">
						<li>
							<a href="/addpatient">Add Patient</a>
						</li>
						<li>
							<a href="/patients">All Patients</a>
						</li>
						<li>
							<a href="/aboutpatient">Patient Details</a>
						</li>
						<li>
							<a href="/editpatient">Edit Patient</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#nav-doctors" data-toggle="collapse" aria-expanded="false">
						<span class="ti-user"></span> Doctors
					</a>
					<ul class="collapse list-unstyled" id="nav-doctors">
						<li>
							<a href="/adddoctor">Add Doctor</a>
						</li>
						<li>
							<a href="/doctors">All Doctors</a>
						</li>
						<li>
							<a href="/aboutdoctor">Doctor Details</a>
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
							<a href="/addappointment">Add Appointment</a>
						</li>
						<li>
							<a href="/appointments">All Appointments</a>
						</li>
						<li>
							<a href="/aboutappointment">Appointment Details</a>
						</li>
						<li>
							<a href="/editappointment">Edit Appointment</a>
						</li>
					</ul>
				</li>
				<li class="active">
						<a href="#nav-payment" data-toggle="collapse" aria-expanded="true">
							<span class="ti-money"></span> Payments
						</a>
						<ul class="collapse list-unstyled show" id="nav-payment">
							<li>
								<a href="/addpayment">Add Payment</a>
							</li>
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
								<span class="ti-key"></span> Room Allotments
							</a>
							<ul class="collapse list-unstyled" id="nav-rooms">
								<li>
									<a href="/addroom">Add Room Allotment</a>
								</li>
								<li>
									<a href="/rooms">All Rooms</a>
								</li>
								<li>
									<a href="/editroom">Edit Room Allotment</a>
								</li>
							</ul>
						</li>
				<li class="nav-level-one">
					<a href="#nav-uiKit" data-toggle="collapse" aria-expanded="false">
						<span class="ti-layout-tab"></span> UI Kit
					</a>
					<ul class="list-unstyled collapse" aria-expanded="true" id="nav-uiKit">
						<li>
							<a href="/typography">Typography</a>
						</li>
						<li>
							<a href="/buttons">Buttons</a>
						</li>
						<li>
							<a href="/cards">Cards</a>
						</li>
						<li>
							<a href="/tabs">Tabs</a>
						</li>
						<li>
							<a href="/accordions">Accordions</a>
						</li>
						<li>
							<a href="/modals">Modals</a>
						</li>
						<li>
							<a href="/lists">Lists &amp; Media Object</a>
						</li>
						<li>
							<a href="/grid">Grid</a>
						</li>
						<li>
							<a href="/progressbars">Progress Bars</a>
						</li>
						<li>
							<a href="/notificationsalerts">Notifications &amp; Alerts</a>
						</li>
						<li>
							<a href="/pagination">Pagination</a>
						</li>
						<li>
							<a href="/carousel">Carousel</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="/tables">
						<span class="ti-layout-menu-v"></span> Tables
					</a>
				</li>
				<li>
					<a href="#nav-charts" data-toggle="collapse" aria-expanded="false">
						<span class="ti-pie-chart"></span> Charts
					</a>
					<ul class="collapse list-unstyled" id="nav-charts">
						<li>
							<a href="/charts1">Morris</a>
						</li>
						<li>
							<a href="/charts2">Flot</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#nav-maps" data-toggle="collapse" aria-expanded="false">
						<span class="ti-location-pin"></span> Maps
					</a>
					<ul class="collapse list-unstyled" id="nav-maps">
						<li>
							<a href="/map1">Google Maps</a>
						</li>
						<li>
							<a href="/map2">Vector Maps</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="/forms">
						<span class="ti-layout-media-overlay-alt-2"></span> Forms
					</a>
				</li>
				<li>
					<a href="#nav-icons" data-toggle="collapse" aria-expanded="false">
						<span class="ti-themify-favicon"></span> icons
					</a>
					<ul class="collapse list-unstyled" id="nav-icons">
						<li>
							<a href="/fontawesome">Font Awesome </a>
						</li>
						<li>
							<a href="/themify">Themify</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="#nav-pages" data-toggle="collapse" aria-expanded="false">
						<span class="ti-file"></span> Other Pages
					</a>
					<ul class="collapse list-unstyled" id="nav-pages">
						<li>
							<a href="/login">Login </a>
						</li>
						<li>
							<a href="/sign-up">Sign Up</a>
						</li>
						<li>
							<a href="/404">404</a>
						</li>
						<li>
							<a href="/blankpage">Blank Page</a>
						</li>
						<li>
							<a href="/pricing">Pricing</a>
						</li>
						<li>
							<a href="/faq">FAQ</a>
						</li>
						<li>
							<a href="/invoice">Invoice</a>
						</li>
						<li>
							<a href="/blankpage">Coming Soon</a>
						</li>
					</ul>
				</li>
			</ul>
			<div class="nav-help animated fadeIn">
				<h5><span class="ti-comments"></span> Need Help</h5>
				<h6>
					<span class="ti-mobile"></span> +1 1234 567 890</h6>
				<h6>
					<span class="ti-email"></span> email@site.com</h6>
				<p class="copyright-text">Copy rights &copy; 2018</p>
			</div>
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
					<h3 class="block-title">Add Payment</h3>
				</div>
				<div class="col-md-6">
					<ol class="breadcrumb">						
						<li class="breadcrumb-item">
							<a href="/">
								<span class="ti-home"></span>
							</a>
                        </li>
                        <li class="breadcrumb-item">Payments</li>
						<li class="breadcrumb-item active">Add Payment</li>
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
							<h3 class="widget-title">Add Payment</h3>
							<form>
								<div class="form-row">
									<div class="form-group col-md-6">
										<label for="patient-id">Patient ID</label>
										<input type="text" class="form-control" placeholder="Patient ID" id="patient-id">
                                    </div>
                                    <div class="form-group col-md-6">
										<label for="patient-name">Patient Name</label>
										<input type="text" class="form-control" placeholder="Patient Name" id="patient-name">
									</div>
									<div class="form-group col-md-6">
										<label for="department">Department</label>
										<select class="form-control" id="department">
											<option>Neuro</option>
											<option>Ortho</option>
											<option>General</option>
										</select>
									</div>
									<div class="form-group col-md-6">
										<label for="doctor-name">Doctor Name</label>
										<input type="text" placeholder="Doctor Name" class="form-control" id="doctor-name">
									</div>
									<div class="form-group col-md-6">
										<label for="adminssion-date">Admission Date</label>
										<input type="date" placeholder="Adminssion Date" class="form-control" id="adminssion-date">
                                    </div>	
                                    <div class="form-group col-md-6">
										<label for="discharge-date">Discharge Date</label>
										<input type="date" placeholder="Discharge Date" class="form-control" id="discharge-date">
                                    </div>	
                                    <div class="form-group col-md-12">
										<h4>Services</h4>										
                                    </div>
                                    <div class="form-group col-md-6">
										<label for="service-name">Service Name</label>
										<input type="text" placeholder="Service Name" class="form-control" id="service-name">
                                    </div>	
                                    <div class="form-group col-md-6">
										<label for="treatment-cost">Cost of Treatment</label>
										<input type="text" placeholder="Cost of Treatment" class="form-control" id="treatment-cost">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <button type="button" class="btn btn-outline-success"><span class="ti-plus"></span> Add Service</button>										
                                    </div>
									<div class="form-group col-md-12">
										<h4>Payment</h4>										
                                    </div>
									<div class="form-group col-md-6" >
										<label for="Total Amount">Total Amount</label>
										<input type="text" placeholder="Total Amount" class="form-control" id="total-amount" name="total-amount" value="{{old('amount')}}">
                                    </div>	
									
									<div class="form-group col-md-6">
										<label for="payment-type">Payment Type</label>
										<select class="form-control" id="payment-type" onchange="paytype();">
											<option value="Cash">Cash</option>
											<option value="UPI">UPI</option>
											<option value="Card">Card</option>
										</select>
									</div>
									<div class="form-group col-md-6" id="divupi" >
										<label for="upi-name">UPI Name</label>
										<select class="form-control" id="upi-name" name="upi-name" value="{{old('upi_name')}}">
											<option>NEFT</option>
											<option>GOOGLE PAY</option>
											<option>RTGS</option>
											<option>PHONE PE</option>
											<option>PAYTM</option>
											<option>OTHERS</option>
										</select>
										<br>
										<label for="UPI Amount">UPI Amount</label>
										<input type="text" placeholder="UPI Amount" class="form-control" id="upiamount" name="upiamount" value="{{old('UPI_amt')}}">
									</div>
									<div class="form-group col-md-6" id="divupi1" >
										<label for="upi-transaction-id">UPI transaction id</label>
										<input type="text" placeholder=" UPI transaction id" class="form-control" id="upitransactionid" name="upitransactionid" value="{{old('transaction_id')}}">
										<br>
										<label for="upi-transaction-id">UPI id</label>
										<input type="text" placeholder=" UPI id" class="form-control" id="upiid" name="upiid" value="{{old('UPI_id')}}">
									</div>
									<div class="form-group col-md-6" id="divcash" >
										<label for="Cash Amount">Cash Amount</label>
										<input type="text" placeholder="Cash Amount" class="form-control" id="cashamount" name="cashamount" value="{{old('card_amt')}}">
                                    </div>	

									<div class="form-group col-md-6" id="divcard">
										<label for="Card Amount">Card Amount</label>
										<input type="text" placeholder="Card No" class="form-control" id="cardamt" name="cardamt" value="{{old('card_no')}}">
                                    	<label for="Card No">Card No</label>
										<input type="text" placeholder="Card No" class="form-control" id="cardno" name="cardno" value="{{old('card_no')}}">
									</div>
									<div class="form-group col-md-6" id="divcard1">
										<label for="Card Holder Name">Card Holder Name</label>
										<input type="text" placeholder="Card Holder Name" class="form-control" id="cardholdername" name="cardholdername" value="{{old('card_holdername')}}">
										<label for="Card Type">Card Type</label>
										<input type="text" placeholder="Card Type" class="form-control" id="cardtype" name="cardtype" value="{{old('card_type')}}">
									</div>		
                                    <div class="form-group col-md-6">
										<label for="advance-paid">Advance Paid</label>
										<input type="text" placeholder="Advance Paid" class="form-control" id="advance-paid">
                                    </div>																	
									<div class="form-check col-md-12 mb-2">
										<div class="text-left">
											<div class="custom-control custom-checkbox">
												<input class="custom-control-input" type="checkbox" id="ex-check-2">
												<label class="custom-control-label" for="ex-check-2">Please Confirm</label>
											</div>
										</div>
									</div>
									<div class="form-group col-md-6 mb-3">
										<button type="submit" class="btn btn-primary btn-lg">Submit</button>
									</div>
								</div>
							</form>
							<!-- Alerts-->
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								<strong>Successfully Done!</strong> Payment added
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



</html>
