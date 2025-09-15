<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_job'] == 'add_job') {
   	$inserted = $scdb->insert('jobs', ['empID' => $eid, 'contractType' => $_POST['contractType'], 'jobTitle' => $_POST['jobTitle'], 'hpw' => $_POST['hpw'], 'salary' => $_POST['salary'], 'positionType' => $_POST['positionType'], 'startDate' => $_POST['startDate'], 'closeDate' => $_POST['closeDate'], 'jobDescription' => $_POST['jobDescription'], 'positions' => $_POST['positions'], 'address1' => $_POST['address1'], 'address2' => $_POST['address2'], 'address3' => $_POST['address3'], 'postcode' => $_POST['postcode'], 'jobRole' => $_POST['jobRole'], 'userID' => $auid]);
	header('Location: view-employer.php?eid='.$eid);
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Job</p>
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
                        <h2 class="text-themecolor w600">Add a New Job</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="view-employer.php?eid=<?php echo $eid;?>">View Employer</a></li>
                                <li class="breadcrumb-item active">Add New Job</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title">Job Details</h4>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Job Title*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <input type="text" name="jobTitle" class="form-control" id="first_name" placeholder="Job Title" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>									

                                    <div class="form-group row">
										<div class="col-sm-12">
                                        	<label for="email_address" class="control-label">Job Description</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <textarea class="form-control" rows="5" name="jobDescription" placeholder="Job Description"></textarea>
                                            </div>
                                        </div>										
                                    </div>
									
									 <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Start Date</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="startDate" class="form-control" id="startDate">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Close Date</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="closeDate" class="form-control" id="closeDate">
                                            </div>
                                        </div>
                                    </div>	

                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Available Positions</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <input type="number" step="1" name="positions" class="form-control" id="positions" placeholder="ed. 3">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                            &nbsp;
                                        </div>
                                    </div>
									
									<h4 class="card-title mt-5">Company Address</h4>

                                    <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                        <p>Please type in the address or postcode in the field below to find the company
                                            address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" id="findAddress"
                                                class="finder-field" onfocus="hideHintSeparateField();"
                                                onblur="showHintSeparateField()" autocomplete="off"
                                                placeholder="Search Address Here...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1"
                                                    value="<?php echo $user['address1'];?>" id="formatted_address_0"
                                                    placeholder="Address Line 1">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2"
                                                    value="<?php echo $user['address2'];?>" id="formatted_address_1"
                                                    placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3"
                                                    value="<?php echo $user['address3'];?>" id="formatted_address_2"
                                                    placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode"
                                                    value="<?php echo $user['postcode'];?>" id="postcode"
                                                    placeholder="Postcode">
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title">Contract Details</h4>
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="username" class="control-label">Contract Type</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <select name="contractType" class="form-control">
													<option value="" selected>--- please select ---</option>
													<option value="Permanent">Permanent</option>
													<option value="Temporary">Temporary</option>
												</select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="username" class="control-label">Position Type</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <select name="positionType" class="form-control">
													<option value="" selected>--- please select ---</option>
													<option value="Full Time">Full Time</option>
													<option value="Part Time">Part Time</option>
												</select>
                                            </div>
                                        </div>
                                    </div>	
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Hours Per Week</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <input type="number" step="0.5" name="hpw" class="form-control" id="hpw" placeholder="eg. 37.5">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Salary Per Hour</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <input type="number" step="0.01" name="salary" class="form-control" id="salary" placeholder="eg. 10.25">
                                            </div>
                                        </div>
                                    </div>
									
									<h4 class="card-title mt-5">Job Role Type</h4>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Job Role*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <select name="jobRole" class="form-control" required>
													<option value="" selected>--- please select ---</option>
													<?php $trades = $scdb->get_results("SELECT * FROM trades ORDER BY trade ASC");
													foreach($trades as $trade){?>
													<option value="<?php echo $trade->ID;?>"><?php echo $trade->trade;?></option>
													<?php } ?>
												</select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
								</div>
							</div>
							
							<!-- <div class="card">
                           		<div class="card-body">										
									<h4 class="card-title">Sector</h4>
									<h6 class="card-subtitle">Choose which sector the job is most suitable to.</h6>
									<div class="d-flex flex-wrap">
										<?php
                                        // $sectors = $scdb->get_results("SELECT * FROM programmes WHERE active = 1 AND ((programme != 'Maths') AND (programme != 'English'))", ARRAY_A);
										// $programmes = unserialize($sectors['programme']);
                                        // foreach ($sectors as $i => $prog) { ?>
                                            <div class="col-4">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="sector[]" class="jp-tick" value="<?php //echo $prog['ID']; ?>" <?php //echo in_array($prog['ID'], $programmes) ? 'checked' : '';?>>
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label"><?php //echo $prog['programme']; ?></span>
                                                    </div>
                                                </label>
                                            </div>
                                        <?php //} ?>
                                    </div>
								</div>
							</div> -->
                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_job" value="add_job" class="btn btn-info btn-lg waves-effect waves-light">Add Job</button> <a href="view-employer.php?eid=<?php echo $eid;?>"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>To add a new job to the system, fill in the details to the left.</p>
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