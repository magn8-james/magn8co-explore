<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
   	
	$check = $scdb->get_var("SELECT COUNT(*) FROM learner_learning_support WHERE leadID = '".$cus['ID']."'");
	if(!$check){
		$inserted = $scdb->insert('learner_learning_support',['leadID' => $cus['ID'], 'lldd' => $_POST['lldd'], 'support' => $_POST['support'], 'personal' => $_POST['personal']]);
	} else {
		$udpated = $scdb->query("UPDATE learner_learning_support SET lldd = '".$_POST['lldd']."', support = '".$_POST['support']."', personal = '".$_POST['personal']."' WHERE leadID = '".$cus['ID']."'");
	}
	header('Location: learner-initial-assessment.php');
}
$cus = getCustomer();
$ls = $scdb->get_results("SELECT * FROM learner_learning_support WHERE leadID = '".$cus['ID']."'", ARRAY_A)[0];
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
            <p class="loader__label">Additional Learning Support</p>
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
                                <li class="breadcrumb-item active">Additional Learning Support</li>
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
                        $activeTab = 5;
                        include 'inc/learner_details_left_nav.php';
                    ?>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
								<h3 class="card-title">Additional Learning Support</h3>
								<hr>
                                <form class="form-horizontal p-t-20" method="post">
                                	<div class="form-group row">
                                        <div class="col-sm-12">   
                                            <label for="first_name" class="control-label">Do you have any learning difficulties, barriers to learning or additional needs?</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="lldd" class="form-control" rows="3" placeholder="Information here"><?php echo $ls['lldd'];?></textarea>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
                                        <div class="col-sm-12">   
                                            <label for="first_name" class="control-label">Do you need any additional support with learning to overcome barriers?</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="support" class="form-control" rows="3" placeholder="Information here"><?php echo $ls['support'];?></textarea>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
                                        <div class="col-sm-12">   
                                            <label for="first_name" class="control-label">Are there any personal circumstances or family commitments we need to be aware of to support you?</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="personal" class="form-control" rows="3" placeholder="Information here"><?php echo $ls['personal'];?></textarea>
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
								<p>Complete as much detailed information as you can for the questions to the left then click Save &amp; Continue.</p>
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