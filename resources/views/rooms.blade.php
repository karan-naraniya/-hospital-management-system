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
	<link rel="stylesheet" href="{{URL::asset('./front/charts/css/morris.css')}}">
	<!-- jvectormap -->
	<link rel="stylesheet" href="{{URL::asset('./front/css/jquery-jvectormap.css')}}">
	<link rel="stylesheet" href="{{URL::asset('./datatable/dataTables.bootstrap4.min.css')}}">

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
					<li class="active">
                        <a href="#nav-rooms" data-toggle="collapse" aria-expanded="true">
                            <span class="ti-key"></span> Room Allotments
                        </a>
                        <ul class="collapse list-unstyled show" id="nav-rooms">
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
					<h3 class="block-title">Allotments</h3>
				</div>
				<div class="col-md-6">
					<ol class="breadcrumb">						
						<li class="breadcrumb-item">
							<a href="/">
								<span class="ti-home"></span>
							</a>
                        </li>
                        <li class="breadcrumb-item">Allotments</li>
						<li class="breadcrumb-item active">All Allotments</li>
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
							<h3 class="widget-title">Allotments List</h3>
							<div class="table-responsive mb-3">
								<table id="tableId" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th class="no-sort">
												<div class="custom-control custom-checkbox">
													<input class="custom-control-input" type="checkbox" id="select-all">
													<label class="custom-control-label" for="select-all"></label>
												</div>
											</th>
											<th>Room</th>
											<th>Room Type</th>
											<th>Patient Name</th>
											<th>Allotment Date</th>
                                            <th>Discharge Date</th>
                                            <th>Doctor Name</th>
											<th>Status</th>
										</tr>
									</thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="1">
                                                    <label class="custom-control-label" for="1"></label>
                                                </div>
                                            </td>
                                            <td>10</td>
                                            <td>Icu</td>
                                            <td>Manoj Kumar</td>
                                            <td>12-11-2018</td>
                                            <td>16-11-2018</td>
                                            <td>Dr Daniel Smith</td>
                                            <td>
                                                <span class="badge badge-success">Available</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="2">
                                                    <label class="custom-control-label" for="2"></label>
                                                </div>
                                            </td>
                                            <td>4</td>
                                            <td>Ac Room</td>
                                            <td>Susan</td>
                                            <td>10-11-2018</td>
                                            <td>-</td>
                                            <td>Dr Daniel Smith</td>
                                            <td>
                                                <span class="badge badge-danger">Not Discharged</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="3">
                                                    <label class="custom-control-label" for="3"></label>
                                                </div>
                                            </td>
                                            <td>2</td>
                                            <td>Ac Room</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>
                                                <span class="badge badge-warning">Not Alloted</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="4">
                                                    <label class="custom-control-label" for="4"></label>
                                                </div>
                                            </td>
                                            <td>3</td>
                                            <td>General</td>
                                            <td>Raj kiran</td>
                                            <td>10-11-2018</td>
                                            <td>12-11-2018</td>
                                            <td>Dr Wilsson</td>
                                            <td>
                                                <span class="badge badge-success">Available</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="5">
                                                    <label class="custom-control-label" for="5"></label>
                                                </div>
                                            </td>
                                            <td>10</td>
                                            <td>Icu</td>
                                            <td>Manoj Kumar</td>
                                            <td>12-11-2018</td>
                                            <td>16-11-2018</td>
                                            <td>Dr Daniel Smith</td>
                                            <td>
                                                <span class="badge badge-success">Available</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="6">
                                                    <label class="custom-control-label" for="6"></label>
                                                </div>
                                            </td>
                                            <td>4</td>
                                            <td>Ac Room</td>
                                            <td>Susan</td>
                                            <td>10-11-2018</td>
                                            <td>-</td>
                                            <td>Dr Daniel Smith</td>
                                            <td>
                                                <span class="badge badge-danger">Not Discharged</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="7">
                                                    <label class="custom-control-label" for="7"></label>
                                                </div>
                                            </td>
                                            <td>2</td>
                                            <td>Ac Room</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>
                                                <span class="badge badge-warning">Not Alloted</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="8">
                                                    <label class="custom-control-label" for="8"></label>
                                                </div>
                                            </td>
                                            <td>3</td>
                                            <td>General</td>
                                            <td>Raj kiran</td>
                                            <td>10-11-2018</td>
                                            <td>12-11-2018</td>
                                            <td>Dr Wilsson</td>
                                            <td>
                                                <span class="badge badge-success">Available</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="9">
                                                    <label class="custom-control-label" for="9"></label>
                                                </div>
                                            </td>
                                            <td>10</td>
                                            <td>Icu</td>
                                            <td>Manoj Kumar</td>
                                            <td>12-11-2018</td>
                                            <td>16-11-2018</td>
                                            <td>Dr Daniel Smith</td>
                                            <td>
                                                <span class="badge badge-success">Available</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="10">
                                                    <label class="custom-control-label" for="10"></label>
                                                </div>
                                            </td>
                                            <td>4</td>
                                            <td>Ac Room</td>
                                            <td>Susan</td>
                                            <td>10-11-2018</td>
                                            <td>-</td>
                                            <td>Dr Daniel Smith</td>
                                            <td>
                                                <span class="badge badge-danger">Not Discharged</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="11">
                                                    <label class="custom-control-label" for="11"></label>
                                                </div>
                                            </td>
                                            <td>2</td>
                                            <td>Ac Room</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>
                                                <span class="badge badge-warning">Not Alloted</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="12">
                                                    <label class="custom-control-label" for="12"></label>
                                                </div>
                                            </td>
                                            <td>3</td>
                                            <td>General</td>
                                            <td>Raj kiran</td>
                                            <td>10-11-2018</td>
                                            <td>12-11-2018</td>
                                            <td>Dr Wilsson</td>
                                            <td>
                                                <span class="badge badge-success">Available</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                
								<!--Export links-->
								<nav aria-label="Page navigation example">
									<ul class="pagination justify-content-center export-pagination">
										<li class="page-item">
											<a class="page-link" href="#"><span class="ti-download"></span> csv</a>
										</li>
										<li class="page-item">
											<a class="page-link" href="#"><span class="ti-printer"></span>  print</a>
										</li>
										<li class="page-item">
											<a class="page-link" href="#"><span class="ti-file"></span> PDF</a>
										</li>
										<li class="page-item">
											<a class="page-link" href="#"><span class="ti-align-justify"></span> Excel</a>
										</li>
									</ul>
								</nav>
								<!-- /Export links-->
								<button type="button" class="btn btn-danger mt-3 mb-0"><span class="ti-trash"></span> DELETE</button>
								<button type="button" class="btn btn-primary mt-3 mb-0"><span class="ti-pencil-alt"></span> EDIT</button>
							</div>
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
	<script src="{{URL::asset('./front/js/custom-datatables.js')}}"></script>
</body>


<!-- Mirrored from www.konnectplugins.com/proclinic/Vertical/rooms.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 19 Jan 2024 08:57:02 GMT -->
</html>
