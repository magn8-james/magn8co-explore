<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_spend'] == 'add_spend') {
	
   	$inserted = $scdb->insert('marketing_spend', ['instagram' => $_POST['instagram'], 'google' => $_POST['google'], 'facebook' => $_POST['facebook'], 'tiktok' => $_POST['tiktok'], 'twitter' => $_POST['twitter'], 'spendDate' => $_POST['spendDate'], 'userID' => $auid]);
	
	
	header('Location: marketing-spend.php');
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
            <p class="loader__label">Add Appointment</p>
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
                        <h2 class="text-themecolor w600">Add a New Marketing Spend Amount</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Add a New Marketing Spend Amount</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title mt-4">Add a new marketing spend amount to the admin system</h4>
                                <h6 class="card-subtitle">Complete the form below.</h6>
                                <form class="form-horizontal p-t-20" method="post">
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">Instagram:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="instagram" class="form-control" id="instagram" placeholder="20.00">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">Google Spend:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="google" class="form-control" id="google" placeholder="20.00">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">Facebook Spend:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="facebook" class="form-control" id="facebook" placeholder="20.00">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">TikTok Spend:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="tiktok" class="form-control" id="tiktok" placeholder="20.00">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">Twitter Spend:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="twitter" class="form-control" id="twitter" placeholder="20.00">
                                            </div>
                                        </div>
                                    </div>
<!--
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">Staff Spend:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="staff" class="form-control" id="staff" placeholder="20.00">
                                            </div>
                                        </div>
                                    </div>
-->
									<div class="form-group row">
                                        <label for="first_name" class="col-sm-3 control-label">Spend Date</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="spendDate" class="form-control" id="spendDate">
                                            </div>
                                        </div>
                                    </div>
																		
									<hr>
                                    <div class="form-group row m-b-0">
                                        <div class="offset-sm-3 col-sm-9">
                                            <button type="submit" name="add_spend" value="add_spend" class="btn btn-info btn-lg waves-effect waves-light">Add Spend</button> <a href="marketing-spend.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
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
								<p>To add new daily marketing spends, complete the form to the left. You can choose the date the marketing spend took place to allow you to backdate payments.</p>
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