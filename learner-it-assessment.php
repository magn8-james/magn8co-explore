<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$cus = getCustomer();

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
	$check = $scdb->get_var("SELECT COUNT(*) FROM learner_signup WHERE leadID = '".$cus['ID']."'");
	if(!$check){
		$inserted = $scdb->insert('learner_signup',['leadID' => $cus['ID'], 'itAssessment' => $_POST['itAssessment'], 'itResult' => $_POST['itResult'], 'itImprovement' => $_POST['itImprovement']]);
	} else {
		$updated = $scdb->query("UPDATE learner_signup SET itAssessment = '".$_POST['itAssessment']."', itResult = '".$_POST['itResult']."', itImprovement = '".$_POST['itImprovement']."' WHERE leadID = '".$cus['ID']."'");	
	}
   	
	header('Location: view-learner.php');
}
$cus = getCustomer();
$su = $scdb->get_results("SELECT * FROM learner_signup WHERE leadID = '".$cus['ID']."'", ARRAY_A)[0];
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
	
    
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Learner Wider Skills</p>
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
                                <li class="breadcrumb-item active">Wider Skills</li>
                            </ol>
							<a href="view-learner.php">
                                <button type="button" class="btn btn-info btn-md ml-3 ml-3">Back to Learner View</button>
                            </a>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-3">
						<a href="learner-aspirations.php" class="d-block new-learner-nav">Aspirations</a>
						<a href="learner-english-maths.php" class="d-block new-learner-nav">English &amp; Maths</a>
						<a href="learner-personal-skills.php" class="d-block new-learner-nav">Personal Skills</a>
						<a href="learner-wider-skills.php" class="d-block new-learner-nav">Wider Skills</a>
                        <a href="learner-it-assessment.php" class="d-block new-learner-nav-active">IT Assessment</a>
					</div>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
								<h3 class="card-title">Learner IT Assessment</h3>
								<hr>
                                <form class="form-horizontal p-t-20" method="post">
									
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="itAssessment" class="control-label">Have you completed an IT Assessment?</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="itAssessment" class="form-control" id="itAssessment" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="N/A" <?php echo $su['itAssessment'] == 'N/A' ? 'selected' : ''; ?>>N/A</option>
                                                    <option value="Yes" <?php echo $su['itAssessment'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                                    <option value="No" <?php echo $su['itAssessment'] == 'No' ? 'selected' : ''; ?>>No</option>
                                                </select>
                                                <script>
                                                $("#itAssessment").change(function() {
                                                    if ($(this).val() == 'Yes') {
                                                        $("#itComplete").removeClass('hidden');
                                                    } else {
                                                        $("#itComplete").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
                                        </div>
                                    </div>
									
									<div id="itComplete" class="<?php if($su['itAssessment'] != 'Yes'){?>hidden<?php } ?>">
										<div class="form-group row">
                                            <div class="col-sm-12">   
												<label for="first_name" class="control-label">IT Initial Assessment Result:</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                    <textarea name="itResult" class="form-control" rows="1" placeholder="Result here"><?php echo $su['itResult'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                &nbsp;
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-sm-12">   
                                                <label for="itImprovement" class="control-label">Areas identified for further development:</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                    <textarea name="itImprovement" class="form-control" rows="4" placeholder="Detailed information here"><?php echo $su['itImprovement'];?></textarea>
                                                </div>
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
								<p>Write a detailed account of the conversation had with the learner.</p>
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