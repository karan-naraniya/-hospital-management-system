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
	<!-- Font-Awesome icons CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/font-awesome.min.css')}}">
	<!-- Animations CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/animate.css')}}">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/styles.css')}}">
	<link rel="stylesheet" href="{{URL::asset('./front/css/red.css')}}" id="style_theme">
	<link rel="stylesheet" href="{{URL::asset('./front/css/responsive.css')}}">

	<script src="{{URL::asset('./front/js/modernizr.min.js')}}"></script>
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
				<a href="/">
					<img src="{{URL::asset('./front/images/logo.png')}}" class="logo" alt="logo">
				</a></div>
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
					<li>
						<a href="#nav-payment" data-toggle="collapse" aria-expanded="false">
							<span class="ti-money"></span> Payments
						</a>
						<ul class="collapse list-unstyled" id="nav-payment">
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
				<li class="active">
					<a href="#nav-pages" data-toggle="collapse" aria-expanded="true">
						<span class="ti-file"></span> Other Pages
					</a>
					<ul class="collapse list-unstyled show" id="nav-pages">
						<li>
							<a href="/login">Login </a>
						</li>
						<li>
							<a href="/signup">Sign Up</a>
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
			<div class="row no-margin-padding">
				<div class="col-md-6">
					<h3 class="block-title">Pricing</h3>
				</div>
				<div class="col-md-6">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">
							<a href="/">
								<span class="ti-home"></span>
							</a>
						</li>
						<li class="breadcrumb-item">Other Pages</li>
						<li class="breadcrumb-item active">Pricing</li>
					</ol>
				</div>
			</div>
			<!-- /Breadcrumb -->
			<!-- Main Content -->
			<div class="container-fluid">		
				<div class="row">
					<div class="col-md-12">
						<div class="widget-area-2 proclinic-box-shadow pb-3">
								<div class="row">
									<!-- Pricing Item -->
									<div class="col-md-6 col-xl-3 s-margin-2">
										<div class="block block-bordered block-themed text-center">
											<div class="block-header bg-muted">
												<h3 class="block-title-new">Freelancer</h3>
											</div>
											<div class="block-content bg-body-light">
												<div class="py-2">
													<h2 class="mb-2 pricing-h2">$29</h2>
													<h6 class="text-muted">per month</h6>
												</div>
											</div>
											<div class="block-content pricing-content">
												<div class="py-2">
													<p>
														<strong>3</strong> Projects
													</p>
													<p>
														<strong>1GB</strong> Storage
													</p>
													<p>
														<strong>1</strong> Monthly Backup
													</p>
													<p>
														<strong>10</strong> Clients
													</p>
													<p>
														<strong>Email</strong> Support
													</p>
												</div>
											</div>
											<div class="block-content block-content-full bg-body-light">
												<span class="btn btn-hero-secondary disabled px-4">
													<i class="fa fa-check mr-1"></i> Active Plan
												</span>
											</div>
										</div>
									</div>
									<!-- /Pricing Item -->
								
									<!-- Pricing Item -->
									<div class="col-md-6 col-xl-3 s-margin-2">
										<a class="block block-link-pop block-bordered text-center" href="javascript:void(0)">
											<div class="block-header">
												<h3 class="block-title-new">Startup</h3>
											</div>
											<div class="block-content bg-body-light">
												<div class="py-2">
													<h2 class="mb-2 pricing-h2">$99</h2>
													<h6 class="text-muted">per month</h6>
												</div>
											</div>
											<div class="block-content pricing-content">
												<div class="py-2">
													<p>
														<strong>10</strong> Projects
													</p>
													<p>
														<strong>30GB</strong> Storage
													</p>
													<p>
														<strong>30</strong> Monthly Backups
													</p>
													<p>
														<strong>500</strong> Clients
													</p>
													<p>
														<strong>FULL</strong> Support
													</p>
												</div>
											</div>
											<div class="block-content block-content-full bg-body-light">
												<span class="btn btn-hero-primary px-4">
													<i class="fa fa-arrow-up mr-1"></i> Upgrade
												</span>
											</div>
										</a>
									</div>
									<!-- /Pricing Item -->
								
									<!-- Pricing Item -->
									<div class="col-md-6 col-xl-3 s-margin-2">
										<a class="block block-link-pop block-bordered text-center" href="javascript:void(0)">
											<div class="block-header">
												<h3 class="block-title-new">Business</h3>
											</div>
											<div class="block-content bg-body-light">
												<div class="py-2">
													<h2 class="mb-2 pricing-h2">$249</h2>
													<h6 class="text-muted">per month</h6>
												</div>
											</div>
											<div class="block-content pricing-content">
												<div class="py-2">
													<p>
														<strong>100</strong> Projects
													</p>
													<p>
														<strong>100GB</strong> Storage
													</p>
													<p>
														<strong>90</strong> Monthly Backups
													</p>
													<p>
														<strong>5000</strong> Clients
													</p>
													<p>
														<strong>FULL</strong> Support
													</p>
												</div>
											</div>
											<div class="block-content block-content-full bg-body-light">
												<span class="btn btn-hero-primary px-4">
													<i class="fa fa-arrow-up mr-1"></i> Upgrade
												</span>
											</div>
										</a>
									</div>
									<!-- /Pricing Item -->
								
									<!-- Pricing Item -->
									<div class="col-md-6 col-xl-3">
										<a class="block block-link-pop block-bordered text-center" href="javascript:void(0)">
											<div class="block-header">
												<h3 class="block-title-new">VIP</h3>
											</div>
											<div class="block-content bg-body-light">
												<div class="py-2">
													<h2 class="mb-2 pricing-h2">$789</h2>
													<h6 class="text-muted">per month</h6>
												</div>
											</div>
											<div class="block-content pricing-content">
												<div class="py-2">
													<p>
														<strong>Unlimited</strong> Projects
													</p>
													<p>
														<strong>Unlimited</strong> Storage
													</p>
													<p>
														<strong>Unlimited</strong> Monthly Backups
													</p>
													<p>
														<strong>Unlimited</strong> Clients
													</p>
													<p>
														<strong>FULL</strong> Support
													</p>
												</div>
											</div>
											<div class="block-content block-content-full bg-body-light">
												<span class="btn btn-hero-primary px-4">
													<i class="fa fa-arrow-up mr-1"></i> Upgrade
												</span>
											</div>
										</a>
									</div>
									<!-- /Pricing Item -->
								</div>
						</div>
					</div>
		
				</div>
		
			</div>
			<!-- /Main Content -->
		</div>
		<!-- Page Content -->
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
	<!-- Custom Script-->
	<script src="{{URL::asset('./front/js/custom.js')}}"></script>
</body>


</html>
