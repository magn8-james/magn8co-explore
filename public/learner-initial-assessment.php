<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
   	
	$check = $scdb->get_var("SELECT COUNT(*) FROM learner_initial_assessment WHERE leadID = '".$cus['ID']."'");
	if(!$check){
		$inserted = $scdb->insert('learner_initial_assessment',['leadID' => $cus['ID'], 'maths' => $_POST['maths'], 'english' => $_POST['english'], 'comp' => $_POST['comp'], 'support' => $_POST['support'], 'mathsQual' => $_POST['mathsQual'], 'englishQual' => $_POST['englishQual'], 'highestQual' => $_POST['highestQual']]);
	} else {
		$udpated = $scdb->query("UPDATE learner_initial_assessment SET maths = '".$_POST['maths']."', english = '".$_POST['english']."', comp = '".$_POST['comp']."', support = '".$_POST['support']."', mathsQual = '".$_POST['mathsQual']."', englishQual = '".$_POST['englishQual']."', highestQual = '".$_POST['highestQual']."' WHERE leadID = '".$cus['ID']."'");
	}
	header('Location: view-learner.php');
}
$cus = getCustomer();
$ia = $scdb->get_results("SELECT * FROM learner_initial_assessment WHERE leadID = '".$cus['ID']."'", ARRAY_A)[0];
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
            <p class="loader__label">Initial Assessment</p>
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
                                <li class="breadcrumb-item active">Initial Assessment</li>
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
                        $activeTab = 6;
                        include 'inc/learner_details_left_nav.php';
                    ?>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
								<h3 class="card-title">Initial Assessment</h3>
								<hr>
                                <form class="form-horizontal p-t-20" method="post">
                                	<div class="form-group row">
										<div class="col-sm-12">
                                        	<label for="first_name" class="control-label">On a scale of 1-5 how confident are you in: Maths, English and IT?</label>                                        
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">    
											<label for="first_name" class="control-label">Maths?</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="maths" class="form-control">
													<option value="" selected>--- please select ---</option>
													<option value="1" <?php echo $ia['maths'] == '1' ? 'selected' : ''; ?>>1</option>
													<option value="2" <?php echo $ia['maths'] == '2' ? 'selected' : ''; ?>>2</option>
													<option value="3" <?php echo $ia['maths'] == '3' ? 'selected' : ''; ?>>3</option>
													<option value="4" <?php echo $ia['maths'] == '4' ? 'selected' : ''; ?>>4</option>
													<option value="5" <?php echo $ia['maths'] == '5' ? 'selected' : ''; ?>>5</option>
												</select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<label for="first_name" class="control-label">English?</label>  
                                        	<div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="english" class="form-control">
													<option value="" selected>--- please select ---</option>
													<option value="1" <?php echo $ia['english'] == '1' ? 'selected' : ''; ?>>1</option>
													<option value="2" <?php echo $ia['english'] == '2' ? 'selected' : ''; ?>>2</option>
													<option value="3" <?php echo $ia['english'] == '3' ? 'selected' : ''; ?>>3</option>
													<option value="4" <?php echo $ia['english'] == '4' ? 'selected' : ''; ?>>4</option>
													<option value="5" <?php echo $ia['english'] == '5' ? 'selected' : ''; ?>>5</option>
												</select>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">   
											<label for="first_name" class="control-label">IT?</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="comp" class="form-control">
													<option value="" selected>--- please select ---</option>
													<option value="1" <?php echo $ia['comp'] == '1' ? 'selected' : ''; ?>>1</option>
													<option value="2" <?php echo $ia['comp'] == '2' ? 'selected' : ''; ?>>2</option>
													<option value="3" <?php echo $ia['comp'] == '3' ? 'selected' : ''; ?>>3</option>
													<option value="4" <?php echo $ia['comp'] == '4' ? 'selected' : ''; ?>>4</option>
													<option value="5" <?php echo $ia['comp'] == '5' ? 'selected' : ''; ?>>5</option>
												</select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									
									<div class="form-group row">
                                        <div class="col-sm-12">   
                                            <label for="first_name" class="control-label">What areas would you like support to improve confidence in these?</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="support" class="form-control" rows="3" placeholder="Information here"><?php echo $ia['support'];?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
										<div class="col-sm-12">
                                        	<label for="first_name" class="control-label">What is the  highest qualification you have in the following subjects so far?</label>                                        
                                        </div>
                                    </div>

                                    <div class="form-group row">
										<div class="col-sm-6">   
											<label for="first_name" class="control-label">Maths:</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="mathsQual" class="form-control" rows="1" placeholder="Qualification level and type"><?php echo $ia['mathsQual'];?></textarea>
                                            </div>
                                        </div>
										<div class="col-sm-6">   
											<label for="first_name" class="control-label">English:</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="englishQual" class="form-control" rows="1" placeholder="Qualification level and type"><?php echo $ia['englishQual'];?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-12">   
                                            <label for="first_name" class="control-label">What is the highest qualification you currently have in any subject?</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <textarea name="highestQual" class="form-control" rows="2" placeholder="Qualification level, type, and subject"><?php echo $ia['highestQual'];?></textarea>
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