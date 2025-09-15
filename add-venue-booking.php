<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$ven = getVenue();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_booking'] == 'add_booking') {
   	$inserted = $scdb->insert('venue_bookings', ['venueID' => $ven['ID'], 'startDate' => $_POST['startDate'], 'endDate' => $_POST['endDate'], 'startTime' => $_POST['startTime'], 'endTime' => $_POST['endTime'], 'capacity' => $_POST['capacity'], 'roomName' => $_POST['roomName']]);
	header('Location: view-venue.php');
}
$ven = getVenue();
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Booking</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
					<!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Add a Venue Booking</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="venues.php">All Venues</a></li>
								<li class="breadcrumb-item"><a href="view-venue.php">View Venue</a></li>
                                <li class="breadcrumb-item active">Add New Booking</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title">Booking Details</h4>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Start Date*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="startDate" class="form-control" id="first_name" placeholder="dd/mm/yyyy" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">End Date*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="endDate" class="form-control" id="first_name" placeholder="dd/mm/yyyy" required>
                                            </div>
                                        </div>
                                    </div>									

                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="control-label">Daily Start Time*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="time" name="startTime" class="form-control" id="first_name" placeholder="eg. 9:00" required>
                                            </div>
                                        </div>	
										<div class="col-sm-6">
                                        	<label for="email_address" class="control-label">Daily End Time*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="time" name="endTime" class="form-control" id="first_name" placeholder="eg. 17:00" required>
                                            </div>
                                        </div>	
                                    </div>
									
									 <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Room Capacity</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                                <input type="number" step="1" name="capacity" class="form-control" id="startDate" placeholder="eg. 25">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Room Name</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" name="roomName" class="form-control" id="startDate" placeholder="eg. boardroom">
                                            </div>
                                        </div>
                                    </div>	
								</div>
							</div>

                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_booking" value="add_booking" class="btn btn-info btn-lg waves-effect waves-light">Add Booking</button> <a href="view-venue.php"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>To add a new booking to the system, add the start and end day off the booking and the daily usage times. Finally, add the capacity of the room being booked.</p>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>