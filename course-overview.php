<?php
include 'load.php';
$ref = $_GET['ref'];
$course = $lardb->get_row("SELECT 
    ld.*,
    la.LearnAimRefTypeDesc,
    ss1.SectorSubjectAreaTier1,
    ss1.SectorSubjectAreaTier1Desc,
    ss2.SectorSubjectAreaTier2,
    ss2.SectorSubjectAreaTier2Desc,
    aoc.AwardOrgName
		FROM LearningDelivery ld
	LEFT JOIN 
    LearnAimRefType la
		ON la.LearnAimRefType = ld.LearnAimRefType
	LEFT JOIN SectorSubjectAreaTier1 ss1 ON ss1.SectorSubjectAreaTier1 = ld.SectorSubjectAreaTier1
	LEFT JOIN SectorSubjectAreaTier2 ss2 ON ss2.SectorSubjectAreaTier2 = ld.SectorSubjectAreaTier2
	LEFT JOIN AwardOrgCode aoc ON aoc.AwardOrgCode = ld.AwardOrgCode
		LEFT JOIN LearnDirectClassSystemCode ldc1 ON ldc1.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode1
		LEFT JOIN LearnDirectClassSystemCode ldc2 ON ldc2.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode2
		LEFT JOIN LearnDirectClassSystemCode ldc3 ON ldc3.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode3
	WHERE LearnAimRef = '$ref'"
	, ARRAY_A);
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
		<p class="loader__label">View Courses</p>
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
				<div class="col-12 text-center">
					<h3 class="text-themecolor w600"><strong><?php echo $course['LearnAimRefTitle'];?></strong></h3>
				</div>
			</div>
		</div>
		<div class="container">
			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12 col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-12 col-md-4">
                                    <?php include 'templates/course-nav.php';?>
								</div>
								<div class="col-12 col-md-8">
									<h3>Overview</h3>
									<table class="table">
										<tr>
											<td><b>Reference</b></td>
											<td><?php echo $course['LearnAimRef'];?></td>
										</tr>
										<tr>
											<td><b>Level</b></td>
											<td><?php echo $course['NotionalNVQLevel'];?></td>
										</tr>
										<tr>
											<td><b>Awarding Body</b></td>
											<td><?php echo $course['AwardOrgName'];?></td>
										</tr>
										<tr>
											<td><b>Type</b></td>
											<td><?php echo $course['LearnAimRefTypeDesc'];?></td>
										</tr>
										<tr>
											<td><b>Guided learning hours</b></td>
											<td><?php echo $course['GuidedLearningHours'] ?: 'Not Provided';?></td>
										</tr>
										<tr>
											<td><b>Level 3 category</b></td>
											<td><?php echo $course['LearnAimRef'];?></td>
										</tr>
										<tr>
											<td><b>Level 2 category</b></td>
											<td><?php echo $course['LearnAimRef'];?></td>
										</tr>
										<tr>
											<td><b>Ofqual total qualification time</b></td>
											<td><?php echo $course['TotalQualificationTime'] ?: 'Not Provided';?></td>
										</tr>
										<tr>
											<td><b>Minimum Ofqual guided learning hours</b></td>
											<td><?php echo $course['OfQualGlhMin'] ?: 'Not Provided';?></td>
										</tr>										<tr>
											<td><b>Maximum Ofqual guided learning hours</b></td>
											<td><?php echo $course['OfQualGlhMax'] ?: 'Not Provided';?></td>
										</tr>
										<tr>
											<td><b>Sector subject area tier 1</b></td>
											<td><?php echo $course['SectorSubjectAreaTier1'] . " - " . $course['SectorSubjectAreaTier1Desc'] ;?></td>
										</tr>
										<tr>
											<td><b>Sector subject area tier 2</b></td>
											<td><?php echo $course['SectorSubjectAreaTier2'] . " - " . $course['SectorSubjectAreaTier2Desc'] ;?></td>
										</tr>
										<tr>
											<td><b>Last modified</b></td>
											<td><?php echo date('j F Y', strtotime($course['Modified_On']));?></td>
										</tr>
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
</body>
</html>