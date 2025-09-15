<?php
	//error_reporting(E_ALL);
	//ini_set("display_errors", 1);
	include 'load.php';
	$search_term = isset($_GET['search']) ? $_GET['search'] : NULL;
	$sid = isset($_GET['sid']) ? $_GET['sid'] : 0;
	$type = isset($_GET['type']) ? $_GET['type'] : null;

	if (!$search_term) {
		$message = "No search term passed!";

		header("Location: booking-learner-search.php?sid=" . $sid . "&message=" . $message);
	}

	if ($search_term && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_learner'])) {
		$lid = $_POST['add_learner'];

		if ($type == 'manual')
		{
			$inserted = $scdb->insert('bookings', 
			[
				'userID' => $auid,
				'scheduleID' => $sid,
				'learnerID' => $lid,
				'manual' => 1
			]);
	
			$message = "Added learner to booking!";
			
			header("Location: booking-calendar.php?msid=" . $sid . "&mbmessage=" . $message);
		}
		else
		{
			$inserted = $scdb->insert('bookings', 
			[
				'userID' => $auid,
				'scheduleID' => $sid,
				'learnerID' => $lid
			]);
	
			$message = "Added learner to booking!";

			header("Location: booking-calendar.php?sid=" . $sid . "&bmessage=" . $message);
		}
	}

	get_header_top();
?>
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
			<p class="loader__label">Find A Learner</p>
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
						<h2 class="text-themecolor w600"><b>Find A Learner</b></h2>
					</div>
					<div class="col-md-7 align-self-center text-right">
						<div class="d-flex justify-content-end align-items-center">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active">Find A Learner</li>
							</ol>
						</div>
					</div>
				</div>

				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-12">
						<div class="card">
							<div class="card-body">
								<form method="post">
									<div class="table-responsive">
										<table id="example" class="table display table-bordered table-striped">
											<thead>
												<tr>
													<th>Name</th>
													<th>Email</th>
													<th>Tel</th>
													<th>Source</th>
													<th>Status</th>
													<th>Last Update</th>
													<th></th>
												</tr>
											</thead>
											<tbody>
												<?php
                                                    $apps = $scdb->get_results("SELECT * FROM leads WHERE concat(firstName, ' ', lastName) LIKE '%" . $search_term . "%' OR tel LIKE '%" . $search_term . "%' OR emailAddress LIKE '%" . $search_term . "%'");
                                                    foreach ($apps as $app) 
                                                    {
                                                        $status = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $app->status . "'", ARRAY_A)[0];
                                                        $source = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = '" . $app->sourceID . "'", ARRAY_A)[0];
												?>
                                                        <tr>
                                                            <td><?php echo $app->firstName . " " . $app->lastName; ?></td>
                                                            <td><?php echo $app->emailAddress; ?></td>
                                                            <td><?php echo $app->tel; ?></td>
                                                            <td><?php echo $source['source']; ?></td>
                                                            <td><?php echo $status['status']; ?></td>
                                                            <td><?php echo $app->statusUpdate ? date('d-m-Y', strtotime($app->statusUpdate)) : 'Unknown'; ?></td>
                                                            <td align="center">
                                                                <button style="border: none; outline: none; background: none;" name="add_learner" value="<?php echo $app->ID; ?>"><i class="fas fa-user-plus fa-lg"></i></button>
                                                            </td>
                                                        </tr>
												<?php 
                                                    } 
                                                ?>
											</tbody>
										</table>
									</div>
								</form>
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
		$(function() {
			$('#example').DataTable({
				"order": [
					[2, 'asc']
				],
				"displayLength": 25,
			});
		});
	</script>
</body>

</html>