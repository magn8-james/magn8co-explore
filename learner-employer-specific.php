<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
   	
	$check = $scdb->get_var("SELECT COUNT(*) FROM learner_employer_specific WHERE leadID = '".$cus['ID']."'");
	if(!$check){
		$inserted = $scdb->insert('learner_employer_specific',['leadID' => $cus['ID'], 'jobRole' => $_POST['job_role'], 'dbsCheck' => $_POST['dbsCheck']]);
	} else {
		$udpated = $scdb->query("UPDATE learner_employer_specific SET jobRole = '".$_POST['job_role']."', dbsCheck = '".$_POST['dbsCheck']."' WHERE leadID = '".$cus['ID']."'");
	}
	header('Location: learner-learning-requirements.php');
}
$cus = getCustomer();
$es = $scdb->get_results("SELECT * FROM learner_employer_specific WHERE leadID = '".$cus['ID']."'", ARRAY_A)[0];
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Employer Specific</p>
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
                        <h2 class="text-themecolor w600"><?php echo $cus['firstName'].' '.$cus['lastName'];?></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="view-learner.php">View Learner</a></li>
                                <li class="breadcrumb-item active">Employer Specific</li>
                            </ol>
							<a href="view-learner.php">
                                <button type="button" class="btn btn-info btn-md ml-3 ml-3">Back to Learner View</button>
                            </a>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <?php 
                        $activeTab = 3;
                        include 'inc/learner_details_left_nav.php';
                    ?>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
								<h3 class="card-title">Employer Specific</h3>
								<hr>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Which job role are you interested in?</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="job_role">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="N/A" <?php echo $es['jobRole'] == "N/A" ? 'selected' : ''; ?>>N/A</option>
                                                    <?php $jobs = $scdb->get_results("SELECT * FROM jobs WHERE active = '1' ORDER BY jobTitle ASC");
                                                    foreach ($jobs as $job) { ?>
                                                        <option value="<?php echo $job->ID; ?>" <?php echo $es['jobRole'] == $job->ID ? 'selected' : ''; ?>><?php echo $job->jobTitle; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="email_address" class="control-label">Do you have anything to declare on a DBS check?</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question-mark"></i></span></div>
                                                <select name="dbsCheck" class="form-control">
													<option value="" selected>--- please select ---</option>
													<option value="Yes" <?php echo $es['dbsCheck'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
													<option value="No" <?php echo $es['dbsCheck'] == 'No' ? 'selected' : ''; ?>>No</option>
												</select>
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>

                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Save &amp; Continue</button> <a href="view-learner.php"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-3">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>Answer the 2 employer specific questions to the left then click Save &amp; Continue.</p>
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