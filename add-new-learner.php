<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
session_start();
$_SESSION['cid'] = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
   	$inserted = $scdb->insert('leads', ['sourceID' => 27, 'firstName' => $_POST['first_name'], 'lastName' => $_POST['last_name'], 'emailAddress' => $_POST['email_address'], 'tel' => $_POST['tel'], 'status' => 1, 'statusUpdate' => date('Y-m-d')]);
	$c = $scdb->get_results("SELECT * FROM leads WHERE lastName = '".$_POST['last_name']."' ORDER BY ID DESC", ARRAY_A)[0];
	$inserted = $scdb->insert('learner_history',['leadID' => $c['ID'], 'action' => 'Learner manually added on to the system.', 'userID' => $auid]);
	$_SESSION['cid'] = $c['ID'];
	
	header('Location: learner-eligibility.php');
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <!--<div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add User</p>
        </div>
    </div>-->

    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
					<!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Add a New Learner</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Add a New Learner</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-3">
						<a href="add-new-learner.php" class="d-block new-learner-nav-active">Contact Details</a>
						<a href="#" class="d-block new-learner-nav">Eligibility</a>
						<a href="#" class="d-block new-learner-nav">Referral Partner</a>
						<a href="#" class="d-block new-learner-nav">Employer Specific</a>
						<a href="#" class="d-block new-learner-nav">Learning Requirements</a>
						<a href="#" class="d-block new-learner-nav">Additional Learning Support</a>
						<a href="#" class="d-block new-learner-nav">Initial Assessment</a>
					</div>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
								<h3 class="card-title">Learner Contact Details</h3>
								<hr>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">First Name*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="control-label">Last Name*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="last_name" class="form-control" id="last_name" placeholder="Last Name" required>
                                            </div>
                                        </div>
                                    </div>									

                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="control-label">Email</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="email_address" class="form-control" id="Email Address" placeholder="Email Address">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Tel</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" name="tel" class="form-control" id="tel" placeholder="Telephone Number">
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>
							
                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Add Learner</button> <a href="/"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-3">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>To add a new learner to the system, fill in the details to the left.</p>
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