<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$s = isset($_GET['s']) ? $_GET['s'] : 'upcoming';
if ($s == 'upcoming') {
    $where = " WHERE assessmentDate >= '" . date('Y-m-d 00:00:00') . "' ";
} else {
    $where = " WHERE assessmentDate < '" . date('Y-m-d 00:00:00') . "' ";
}
$centre = $scdb->get_results("SELECT * FROM assessment_centres WHERE ID = '" . $id . "'", ARRAY_A)[0];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_centre'] == 'add_centre') {

    $inserted = $scdb->insert('classes', ['centreID' => $id, 'assessmentDate' => $_POST['assess_date']]);

}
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
		<p class="loader__label">View Assessment Centre</p>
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
					<h2 class="text-themecolor w600"><b>View Assessment Centre</b></h2>
				</div>
				<div class="col-md-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
							<li class="breadcrumb-item"><a href="assessment-centres.php">All Centres</a></li>
							<li class="breadcrumb-item active">View Assessment Centre</li>
						</ol>
						<a href="#" data-toggle="modal" data-target="#verticalcenter">
							<button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Assessment Date</button>
						</a>
					</div>
				</div>
			</div>

			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12 col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row" style="background: #edf1f5;padding: 10px;">
								<div class="col-12 col-md-4">
									<h3><strong><?php echo $centre['name']; ?></strong></h3>
									<p><?php echo nl2br($centre['address']); ?></p>
								</div>
								<div class="col-12 col-md-4">
									&nbsp;
								</div>
								<div class="col-12 col-md-4">
									<select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
										<option value="view-assessment-centre.php?s=upcoming&id=<?php echo $id; ?>" <?php if ($s == 'upcoming'){ ?>selected<?php } ?>>All Upcoming Dates</option>
										<option value="view-assessment-centre.php?s=past&id=<?php echo $id; ?>" <?php if ($s == 'past'){ ?>selected<?php } ?>>All Past Dates</option>
									</select>
								</div>
							</div>

							<div class="table-responsive mt-40">
								<table id="example" class="table display table-bordered table-striped">
									<thead>
									<tr>
										<th>Date</th>
										<th>Time</th>
										<th>Learners</th>
										<th>Attended</th>
										<th>Not Attended</th>
										<th>Tools</th>
									</tr>
									</thead>
									<tbody>
                                    <?php
                                    $dates = $scdb->get_results("SELECT * FROM classes $where AND centreID = '" . $id . "' ORDER BY assessmentDate ASC");
                                    foreach ($dates as $date) {
                                        $learners = $scdb->get_var("SELECT COUNT(*) FROM class_attendance WHERE classID = '" . $date->ID . "'");
                                        $attendees = $scdb->get_var("SELECT COUNT(*) FROM class_attendance WHERE classID = '" . $date->ID . "' AND attended = 1");
                                        $non_attendees = $scdb->get_var("SELECT COUNT(*) FROM class_attendance WHERE classID = '" . $date->ID . "' AND attended = 2");
                                        ?>

										<tr>
											<td><?php echo date('jS M Y', strtotime($date->assessmentDate)); ?></td>
											<td><?php echo date('h:ia', strtotime($date->assessmentDate)); ?></td>
											<td><?php echo $learners; ?></td>
											<td><?php echo $attendees; ?></td>
											<td><?php echo $non_attendees; ?></td>
											<td>
												<a href="view-assessment-group.php?gid=<?php echo $date->ID; ?>&id=<?php echo $id; ?>&s=<?php echo $s; ?>">
													<i class="fas fa-search fa-lg"></i>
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
			</div>
		</div>
	</div>

	<div id="verticalcenter" class="modal" tabindex="-1" role="dialog" aria-labelledby="vcenter" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="vcenter">Add Assessment Date</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<form method="post">
						<h3>Select a Date and Time</h3>
						<input type="datetime-local" name="assess_date" class="form-control">


						<button type="submit" name="add_centre" value="add_centre" class="btn btn-info mt-3"><i class="fa fa-plus-circle"></i> Add Assessment Date</button>
						<button type="button" class="btn btn-danger waves-effect ml-3 mt-3" data-dismiss="modal">Cancel</button>

					</form>

				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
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