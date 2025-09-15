<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
session_start();
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : $_SESSION['ccid'];
$cc = getComCourse($ccid);

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_aim'] == 'add_aim') 
{
   	$inserted = $scdb->insert('commercial_course_aims', ['courseID' => $ccid,'aimID' => $_POST['aim']]);
	$fail = 1;
	$fail_copy = 'Aim added to course, add another below or click on the continue button.';
    $cohorts = $scdb->get_results("SELECT ID FROM commercial_course_cohorts WHERE courseID = '".$ccid."' AND active = 1", ARRAY_A);

    foreach ($cohorts as $cohort) {
        $scdb->insert('commercial_cohort_aims', [
            'cohortID' => $cohort['ID'],
            'aimID' => $_POST['aim'],
        ]);
    }
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
		
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Build a Course</p>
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
                        <h2 class="text-themecolor w600"><?php echo $cc['courseName'];?></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="commercial-courses.php">All Courses</a></li>
                                <li class="breadcrumb-item active">Build a Course</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Add a Learning Aim</h4>
								<?php 
								if($fail==1){?>
								<div class="more_bg">
									<?php echo $fail_copy;?>
								</div>
								<?php } ?>
                                <form class="form-horizontal p-t-20" method="post">
									<div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please choose a Learning Aim: </label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="aim" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $aims = $scdb->get_results("SELECT * FROM commercial_aims ORDER BY aimName ASC");
                                                    foreach ($aims as $aim){?>
                                                    <option value="<?php echo $aim->ID;?>"><?php echo $aim->aimName;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="add_aim" value="add_aim" class="btn btn-info btn-lg waves-effect waves-light">Add Aim</button>
											<?php if($fail || isset($_GET['ccid'])) {?>
											<a href="view-commercial-course.php?ccid=<?php echo $ccid;?>"><button type="button" class="btn btn-secondary btn-lg">Continue</button></a>
											<?php }?>
                                        </div>
                                    </div>
								</div>
							</div>							
                        </form>
						<div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Aims Added to this Course</h4>
								<div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Aim Name</th>
                                                <th>Aim Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php
											$funws = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '".$ccid."'");
											foreach($funws as $funw){
											$getAim = $scdb->get_results("SELECT * FROM commercial_aims WHERE ID = '".$funw->aimID."'", ARRAY_A)[0];?>
											<tr>
												<td><?php echo $getAim['aimName'];?></td>
												<td><?php echo $getAim['aimDescription'];?></td>
											</tr>
											<?php } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h4 class="card-title section_title">Information</h4>
								<p>When building a new course for offering, follow the next 3 steps.</p>
								<p><strong>STEP 1: </strong> Create Course name and choose Source of funding.</p>
								<p><strong>STEP 2: </strong> Choose the Learning Aim(s) - can choose multiple.</p>
								<p><strong>STEP 3: </strong> Create a Cohort (can be skipped and added later).</p>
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
	<script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>