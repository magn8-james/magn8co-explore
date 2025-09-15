<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
   	
	$check = $scdb->get_var("SELECT COUNT(*) FROM learner_eligibility WHERE leadID = '".$cus['ID']."'");
	if(!$check){
		$inserted = $scdb->insert('learner_eligibility',['leadID' => $cus['ID'], 'otherCourse' => $_POST['otherCourse'], 'otherCourseInfo' => $_POST['otherCourseInfo'], 'otherPXICourse' => $_POST['otherPXICourse'], 'otherPXICourseInfo' => $_POST['otherPXICourseInfo'], 'gender' => $_POST['gender'], 'niNumber' => $_POST['niNumber'], 'address1' => $_POST['address1'], 'address2' => $_POST['address2'], 'address3' => $_POST['address3'], 'postcode' => $_POST['postcode'], 'ethnicity' => $_POST['ethnicity'], 'fromUK' => $_POST['fromUK'], 'cob' => $_POST['cob'], 'whatID' => $_POST['whatID'], 'working' => $_POST['working'], 'workInfo' => $_POST['workInfo'], 'workThreshold' => $_POST['workThreshold']]);
	} else {
		$udpated = $scdb->query("UPDATE learner_eligibility SET otherCourse = '".$_POST['otherCourse']."', otherCourseInfo = '".$_POST['otherCourseInfo']."', otherPXICourse = '".$_POST['otherPXICourse']."', otherPXICourseInfo = '".$_POST['otherPXICourseInfo']."', gender = '".$_POST['gender']."', niNumber = '".$_POST['niNumber']."', address1 = '".$_POST['address1']."', address2 = '".$_POST['address2']."', address3 = '".$_POST['address3']."', postcode = '".$_POST['postcode']."', ethnicity = '".$_POST['ethnicity']."', fromUK = '".$_POST['fromUK']."', cob = '".$_POST['cob']."', whatID = '".$_POST['whatID']."', working = '".$_POST['working']."', workInfo = '".$_POST['workInfo']."', workThreshold = '".$_POST['workThreshold']."' WHERE leadID = '".$cus['ID']."'");
	}
	$updated = $scdb->query("UPDATE leads SET dob = '".$_POST['dob']."' WHERE ID = '".$cus['ID']."'");
	header('Location: learner-referral-partner.php');
}
$cus = getCustomer();
$el = $scdb->get_results("SELECT * FROM learner_eligibility WHERE leadID = '".$cus['ID']."'", ARRAY_A)[0];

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
            <p class="loader__label">Learner Eligibility</p>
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
                                <li class="breadcrumb-item active">Add Eligibility</li>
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
                        $activeTab = 1;
                        include 'inc/learner_details_left_nav.php';
                    ?>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
								<h3 class="card-title">Learner Eligibility</h3>
								<hr>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Are you currently doing any other course?</label>                                        
                                        </div>
                                        <div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Are you currently working?</label>                                        
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">                                      
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="otherCourse" class="form-control" id="otherCourse" required>
													<option value="" selected>--- please select ---</option>
													<option value="Yes" <?php echo $el['otherCourse'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
													<option value="No" <?php echo $el['otherCourse'] == 'No' ? 'selected' : ''; ?>>No</option>
												</select>
												<script>
                                                $("#otherCourse").change(function() {
                                                    if ($(this).val() == 'Yes') {
                                                        $("#oc").removeClass('hidden');
                                                    } else {
                                                        $("#oc").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
                                        </div>
										<div class="col-sm-6">                                      
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="working" class="form-control" id="working" required>
													<option value="" selected>--- please select ---</option>
													<option value="Yes" <?php echo $el['working'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
													<option value="No" <?php echo $el['working'] == 'No' ? 'selected' : ''; ?>>No</option>
												</select>
												<script>
                                                $("#working").change(function() {
                                                    if ($(this).val() == 'Yes') {
                                                        $("#work").removeClass('hidden');
                                                    } else {
                                                        $("#work").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="oc" class="<?php if($el['otherCourse'] != 'Yes'){?>hidden<?php } ?>">
										<div class="form-group row">
                                            <div class="col-sm-12">   
												<label for="first_name" class="control-label">Please give information here.</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                    <textarea name="otherCourseInfo" class="form-control" rows="3" placeholder="Information here"><?php echo $el['otherCourseInfo'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                &nbsp;
                                            </div>
                                        </div>
									</div>

									<div id="work" class="<?php if($el['working'] != 'Yes'){?>hidden<?php } ?>">
										<div class="form-group row">
                                            <div class="col-sm-12">   
												<label for="first_name" class="control-label">Please provide employer details here:</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                    <textarea name="workInfo" class="form-control" rows="3" placeholder="Details here"><?php echo $el['workInfo'];?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="workThreshold" class="control-label">Are you earning below the threshold amount?</label> 
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                    <select name="workThreshold" class="form-control" id="workThreshold" required>
                                                        <option value="" selected>--- please select ---</option>
                                                        <option value="N/A" <?php echo $el['workThreshold'] == 'N/A' ? 'selected' : ''; ?>>N/A</option>
                                                        <option value="Yes" <?php echo $el['workThreshold'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo $el['workThreshold'] == 'No' ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
									</div>
									
									<div class="form-group row mt-4">
										<div class="col-sm-12">
                                        	<label for="first_name" class="control-label">Have you previously done a course with PET-Xi?</label>                                        
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">                                      
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                <select name="otherPXICourse" class="form-control" id="otherPXICourse" required>
													<option value="" selected>--- please select ---</option>
													<option value="Yes" <?php echo $el['otherPXICourse'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
													<option value="No" <?php echo $el['otherPXICourse'] == 'No' ? 'selected' : ''; ?>>No</option>
												</select>
												<script>
                                                $("#otherPXICourse").change(function() {
                                                    if ($(this).val() == 'Yes') {
                                                        $("#opxic").removeClass('hidden');
                                                    } else {
                                                        $("#opxic").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									<div id="opxic" class="<?php if($el['otherPXICourse'] != 'Yes'){?>hidden<?php } ?>">
										<div class="form-group row">
                                            <div class="col-sm-12">   
												<label for="first_name" class="control-label">Please give information here.</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                                    <textarea name="otherPXICourseInfo" class="form-control" rows="3" placeholder="Information here"><?php echo $el['otherPXICourseInfo'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                &nbsp;
                                            </div>
                                        </div>
									</div>
									
			

                                    <div class="form-group row mt-4">
										<div class="col-sm-6">
                                        	<label for="email_address" class="control-label">Date of Birth</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="dob" value="<?php echo $cus['dob'];?>" class="form-control">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Gender</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-genderless"></i></span></div>
                                                <select class="form-control" name="gender">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_sex ORDER BY code ASC");
                                                    foreach ($statuses as $stat) {
                                                        ?>
                                                        <option value="<?php echo $stat->code; ?>" <?php echo $el['gender'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                        	<label for="email_address" class="control-label">NI Number</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                                <input type="text" name="niNumber" value="<?php echo $el['niNumber'];?>" class="form-control" placeholder="eg. JC657632D">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
								</div>
							</div>
							
							
							<div class="card">
                                <div class="card-body">
                                    <h3 class="card-title">Address Details</h3>
                                    <hr>
									 <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
										<p>Please type in the address or postcode in the field below to find the learners address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" id="txtAddressSearchSeparateField" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                        </div>
                                    </div>
									
                                    <div class="form-group row">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1" value="<?php echo $el['address1'];?>" id="txtLine1SeparateField" placeholder="Address Line 1">
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2" value="<?php echo $el['address2'];?>" id="txtTownSeparateField" placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3" value="<?php echo $el['address3'];?>" id="txtCountySeparateField" placeholder="Address Line 3">
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode" value="<?php echo $el['postcode'];?>" id="txtPostcodeSeparateField" placeholder="Postcode">
                                            </div>
                                        </div>
                                    </div>
									
								</div>
							</div>
							
							<div class="card">
                                <div class="card-body">
                                    <h3 class="card-title">Enthicity &amp; Residencial</h3>
                                    <hr>
									<div class="form-group row mt-4">
										<div class="col-sm-12">
                                        	<label for="email_address" class="control-label">Ethnicity?</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-alt-circle-right"></i></span></div>
                                               <select class="form-control" name="ethnicity">
                                                  <option value="" selected>--- please select ---</option>
                                                  <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
                                                  foreach ($statuses as $stat) {
                                                      ?>
                                                      <option value="<?php echo $stat->code; ?>" <?php echo $el['ethnicity'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                                  <?php } ?>
                                              </select>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Was you born in the UK?</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-globe"></i></span></div>
                                                <select class="form-control" name="fromUK" id="fromUK">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Yes" <?php echo $el['fromUK'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
													<option value="No" <?php echo $el['fromUK'] == 'No' ? 'selected' : ''; ?>>No</option>
												</select>
												<script>
                                                $("#fromUK").change(function() {
                                                    if ($(this).val() == 'No') {
                                                        $("#which").removeClass('hidden');
                                                    } else {
                                                        $("#which").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<div id="which" class="hidden">
                                                <label for="email_address" class="control-label">What country did you come to UK from</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-globe"></i></span></div>
                                                    <input type="text" name="cob" value="<?php echo $el['cob'];?>" class="form-control">
                                                </div>
											</div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-4">
										<div class="col-sm-12">
                                        	<label for="email_address" class="control-label">What ID documents do you have?</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-globe"></i></span></div>
                                                <textarea name="whatID" class="form-control" placeholder="Information here" rows="3"><?php echo $el['whatID'];?></textarea>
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
								<p>Answer as many eligibility questions to the left as possible before continuing.</p>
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