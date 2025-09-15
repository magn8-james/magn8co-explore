<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$jid = isset($_GET['jid']) ? $_GET['jid'] : 0;
$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;
$job = $scdb->get_results("SELECT * FROM jobs WHERE ID = '" . $jid . "'", ARRAY_A)[0];
$emp = $scdb->get_results("SELECT * FROM employers WHERE ID = '" . $eid . "'", ARRAY_A)[0];

if($eid == 0){ $backlink = 'job-board.php'; } else { $backlink = 'view-employer.php?eid='.$eid; }

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<body class="horizontal-nav skin-megna fixed-layout">
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">View Job</p>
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
					<h2 class="text-themecolor w600"><b><?php echo $job['jobTitle']; ?></b></h2>
				</div>
				<div class="col-md-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php">Home</a></li>
							<li class="breadcrumb-item"><a href="<?php echo $backlink;?>">All Jobs</a></li>
							<li class="breadcrumb-item active">View Job</li>
					</div>
					</ol>
				</div>
			</div>
		</div>

		<!--- PAGE CONTENT --->

		<div class="row">
			<div class="col-12 col-md-12">
				<div class="row mt-4">
					<div class="col-md-4">
						<div class="card">
							<div class="card-body">
								<div class="row section_title align-items-centre justify-content-md-between">
									<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i>Job Details</div></h4> <a href="edit-job.php?jid=<?php echo $jid;?>" title="Edit Job" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
								</div>
								<h4 class="mt-3"><strong><?php echo $job['jobTitle']; ?></strong></h4>
								
								<p><strong>Job Description</strong><br><?php echo $job['jobDescription'];?></p>

                                <div class="row row_border mt-3">
                                    <div class="col-4"><strong>Contract Type: </strong></div>
                                    <div class="col-8"><?php echo $job['contractType']; ?></div>
                                </div>
								<div class="row row_border mt-3">
                                    <div class="col-4"><strong>Position Type: </strong></div>
                                    <div class="col-8"><?php echo $job['positionType']; ?></div>
                                </div>
                                <div class="row row_border">
                                    <div class="col-4"><strong>Hours per Week: </strong></div>
                                    <div class="col-8"><?php echo $job['hpw']; ?></div>
                                </div>
                                <div class="row row_border">
                                    <div class="col-4"><strong>Salary (per hour): </strong></div>
                                    <div class="col-8"><?php echo $job['salary']; ?></div>
                                </div>
								<div class="row row_border">
                                    <div class="col-4"><strong>Open Positions: </strong></div>
                                    <div class="col-8"><?php echo $job['positions']; ?></div>
                                </div>
                               <div class="row row_border">
									<div class="col-4"><strong>Sector: </strong></div>
									<div class="col-8"><?php 
										// If job has sectors stored as serialized array
										if (!empty($job['sector'])) {
											$programmes = unserialize($job['sector']);
											if (is_array($programmes)) {
												$sectorNames = [];
												foreach ($programmes as $progId) {
													$sector = $scdb->get_row("SELECT name FROM sectors WHERE active = 1 AND ID = '" . $progId . "'");
													if ($sector) {
														$sectorNames[] = $sector->name;
													}
												}
												echo implode(', ', $sectorNames);
											}
										}
										// If employer has a single sector
										else if (!empty($emp['sector'])) {
											$sector = $scdb->get_row("SELECT name FROM sectors WHERE active = 1 AND ID = '" . $emp['sector'] . "'");
											if ($sector) {
												echo $sector->name;
											} else {
												echo 'Sector not found';
											}
										}
										else {
											echo 'No sector assigned';
										}
									?></div>
								</div>
								<div class="row row_border">
                                    <div class="col-4"><strong>Start Date: </strong></div>
                                    <div class="col-8"><?php echo date('d/m/Y',strtotime($job['startDate'])); ?></div>
                                </div>
								<div class="row row_border">
                                    <div class="col-4"><strong>Close Date: </strong></div>
                                    <div class="col-8"><?php echo date('d/m/Y',strtotime($job['closeDate'])); ?></div>
                                </div>
							</div>
						</div>
					</div>
					<div class="col-md-8">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title section_title">Booked Interviews</h4>
								<table id="active_cohorts" class="table display table-bordered table-striped">
									<thead>
									<tr>
										<th>Learner</th>
										<th>Email</th>
										<th>Tel</th>
										<th>Interview</th>
									</tr>
									</thead>
									<tbody>
                                    <?php
                                    $interviews = $scdb->get_results("SELECT * FROM interviews WHERE jobID = '".$job->ID."'");
                                    foreach ($interviews as $int) {
                                        $lead = $scdb->get_results("SELECT * FROM leads WHERE ID = '" . $int->leadID . "'", ARRAY_A)[0];
                                         ?>
											<tr>
												<td><?php echo $lead['firstName']." ".$lead['lastName'];?></td>
												<td><a href="mailto:<?php echo $lead['emailAddress'];?>"><?php echo $lead['emailAddress'];?></a></td>
												<td><?php echo $lead['tel'];?></td>
												<td><?php echo date('d/m/Y h:ia', strtotime($job->interviewDate)); ?></td>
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
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

<script>
    $(function () {
        // For select 2
        $(".select2").select2();
        $('.dropify').dropify();

    });
</script>
<script>
    $(function () {
        $('#active_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],

            "displayLength": 25,
            "scrollY": '400px',
        });
    });
    $(function () {
        $('#completed_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25,
            "scrollY": '400px',
        });
    });
</script>
</body>

</html>