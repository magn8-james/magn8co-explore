<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_learner'] == 'edit_learner') {
   $updated = $scdb->query("UPDATE leads SET firstName = '".$_POST['first_name']."', lastName = '".$_POST['last_name']."', dob = '".date('Y-m-d',strtotime($_POST['dob']))."', emailAddress = '".$_POST['email_address']."', tel = '".$_POST['tel']."', address1 = '".$_POST['address1']."', postcode = '".$_POST['postcode']."' WHERE ID = '".$cus['ID']."'");
	
	$inserted = $scdb->insert('customer_notes',['leadID' => $cus['ID'], 'note' => 'The learners details have been edited to correct errors in their EOI.', 'userID' => $auid]);
	header('Location: view-learner.php');
	exit();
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
            <p class="loader__label">Edit Learner Details</p>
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
                        <h2 class="text-themecolor w600">Edit Learner Details</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Edit Learner Details</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title mt-4">Edit Learner details</h4>
                                <h6 class="card-subtitle">Update the details initially uploaded in the EOI form.</h6>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">First Name*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="first_name" class="form-control" id="first_name" value="<?php echo $cus['firstName'];?>" placeholder="First Name" required>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label for="last_name" class="col-sm-3 control-label">Last Name*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="last_name" class="form-control" id="last_name" value="<?php echo $cus['lastName'];?>" placeholder="Last Name" required>
                                            </div>
                                        </div>
                                    </div>	
									<div class="form-group row">
                                        <label for="tel" class="col-sm-3 control-label">Date of Birth</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="text" name="dob" class="form-control date_mask" id="tel" value="<?php echo date('d/m/Y',strtotime($cus['dob']));?>" placeholder="DD/MM/YYYY">
                                            </div>
                                        </div>
                                    </div>
									<hr>
                                    <div class="form-group row">
                                        <label for="email_address" class="col-sm-3 control-label">Email</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                <input type="email" name="email_address" class="form-control" id="Email Address" value="<?php echo $cus['emailAddress'];?>" placeholder="Email Address">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tel" class="col-sm-3 control-label">Tel</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-phone"></i></span></div>
                                                <input type="text" name="tel" class="form-control" id="tel" value="<?php echo $cus['tel'];?>" placeholder="Telephone Number">
                                            </div>
                                        </div>
                                    </div>
                                    
									<hr>
                                    <div class="form-group row">
                                        <label for="email_address" class="col-sm-3 control-label">Address 1</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" name="address1" class="form-control" id="Email Address" value="<?php echo $cus['address1'];?>" placeholder="Address Line 1">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tel" class="col-sm-3 control-label">Postcode</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" name="postcode" class="form-control" id="tel" value="<?php echo $cus['postcode'];?>" placeholder="Postcode">
                                            </div>
                                        </div>
                                    </div>
									<hr>
                                    <div class="form-group row m-b-0">
                                        <div class="offset-sm-3 col-sm-9">
                                            <button type="submit" name="edit_learner" value="edit_learner" class="btn btn-success btn-lg waves-effect waves-light">Update Learner</button> <a href="view-learner.php"><button type="button" class="btn btn-info btn-lg">Cancel</button></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>Use this form to update any basic information associated with this learner. Once you update the learner, you will be redirected back to the Learner View page.</p>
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
	<script src="dist/js/jquery.maskedinput.js"></script>
	<script>
        jQuery(function($){
           $(".date_mask").mask("99-99-9999",{placeholder:"dd-mm-yyyy"});
        });
	</script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>