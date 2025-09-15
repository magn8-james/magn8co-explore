<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$s = isset($_GET['s']) ? $_GET['s'] : 'upcoming';
$ven = getVenue();
if($ven['address2'] != ''){ $add2 = ',<br>'.$ven['address2']; } else { $add2 = ''; }
if($ven['address3'] != ''){ $add3 = ',<br>'.$ven['address3']; } else { $add3 = ''; }
if($ven['postcode'] != ''){ $postcode = ',<br>'.$ven['postcode']; } else { $postcode = ''; }
if ($s == 'upcoming') {
    $where = " WHERE endDate >= '" . date('Y-m-d') . "' ";
} else {
    $where = " WHERE endDate < '" . date('Y-m-d') . "' ";
}
$ven = getVenue();
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">View Venue</p>
	</div>
</div>

<div id="main-wrapper">
    <?php
    get_topbar();
    get_leftbar();
    ?>
	<div class="page-wrapper">
		<div class="container-fluid">
			<div class="row page-titles">
				<!--- BREADCUMBS --->
				<div class="col-md-5 align-self-center">
					<h2 class="text-themecolor w600"><b>View Venue</b></h2>
				</div>
				<div class="col-md-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php">Home</a></li>
							<li class="breadcrumb-item"><a href="venues.php">All Venues</a></li>
							<li class="breadcrumb-item active">View Venue</li>
						</ol>
						<a href="add-venue-booking.php">
							<button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Booking</button>
						</a>
					</div>
				</div>
			</div>

			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12 col-md-9">
					<div class="card">
						<div class="card-body">
							<div class="row" style="background: #edf1f5;padding: 10px;">
								<div class="col-12 col-md-4">
									<h3><strong><?php echo $ven['venueName']; ?></strong></h3>
									<p><?php echo $ven['address1'].$add2.$add3.$postcode;?></p>
								</div>
								<div class="col-12 col-md-4">
									&nbsp;
								</div>
								<div class="col-12 col-md-4">
									<select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
										<option value="view-venue.php?s=upcoming&id=<?php echo $ven['ID']; ?>" <?php if ($s == 'upcoming'){ ?>selected<?php } ?>>All Upcoming Dates</option>
										<option value="view-venue.php?s=past&id=<?php echo $ven['ID']; ?>" <?php if ($s == 'past'){ ?>selected<?php } ?>>All Past Dates</option>
									</select>
								</div>
							</div>

							<div class="table-responsive mt-40">
								<table id="example" class="table display table-bordered table-striped">
									<thead>
									<tr>
										<th>Room Name</th>
										<th>Start Date</th>
										<th>End Attended</th>
										<th>Start Time</th>
										<th>End Time</th>
										<th>Room Capacity</th>
										<th>Tools</th>
									</tr>
									</thead>
									<tbody>
                                    <?php
                                    $dates = $scdb->get_results("SELECT * FROM venue_bookings $where AND venueID = '" . $ven['ID'] . "' ORDER BY startDate ASC");
                                    foreach ($dates as $date) {
                                  
                                        ?>

										<tr>
											<td><?php echo $date->roomName; ?></td>
											<td><?php echo date('jS M Y', strtotime($date->startDate)); ?></td>
											<td><?php echo date('jS M Y', strtotime($date->endDate)); ?></td>
											<td><?php echo date('h:ia', strtotime($date->startTime)); ?></td>
											<td><?php echo date('h:ia', strtotime($date->endTime)); ?></td>
											<td><?php echo $date->capacity; ?></td>
											<td>
												<a href="edit-venue-booking.php?s=<?php echo $s;?>&b=<?php echo $date->ID;?>">
													<i class="fas fa-pencil-alt fa-lg"></i>
												</a>
											</td>
										</tr>


                                    <?php } ?>

									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>

				<div class="col-12 col-md-3">
					<div class="card">
						<div class="card-body">
							<h4 class="section_title card-title">Venue Documents</h4>

							<table class="table">
								<tbody>
								<?php if($ven['vettingDocument']) {?>
								<tr>
									<td>Venue Vetting Document</td>
									<td>
										<a href="uploaded_docs/venues/<?php echo $ven['vettingDocument'];?>" target="_blank" class="btn btn-xs btn-primary">Download</a>
									</td>
								</tr>
								<?php }?>
								<?php if($ven['bookingTCDocument']) {?>
								<tr>
									<td>Booking Terms & Conditions</td>
									<td>
									<a href="uploaded_docs/venues/<?php echo $ven['bookingTCDocument'];?>" target="_blank" class="btn btn-xs btn-primary">Download</a>
									</td>
								</tr>
								<?php }?>
								<?php if(!$ven['bookingTCDocument'] && !$ven['vettingDocument']) {?>
									<tr>
										<td colspan="2">There are no documents uploaded with this venue.</td>
									</tr>
								<?php }?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<footer class="footer">
        <?php include("inc/footer-text.php"); ?>
	</footer>
</div>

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
<!--morris JavaScript -->
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
<script>
    $(function () {
        $('#example').DataTable({
            "order": [
                [0, 'desc']
            ],
            "displayLength": 25,
        });
    });
</script>
</body>

</html>