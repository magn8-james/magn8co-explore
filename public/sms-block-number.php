<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['block_number'] == 'block_number') 
{
    $number = formatNumber($_POST['tel']);
   	$inserted = $scdb->insert('sms_blocked_numbers', 
    [
        'number' => $number, 
        'blockDate' => time()
    ]);
	header('Location: view-blocklist.php');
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
            get_topbar();
            get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Block Number");
                    close_breadcrumbs();
                ?>
				
				<div class="row">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-3 control-label">Number*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="tel" class="form-control" placeholder="Phone Number" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <button type="submit" name="block_number" value="block_number" class="btn btn-info btn-md waves-effect waves-light">Block Number</button> 
                                        <a href="view-blocklist.php" class="ml-2"><button type="button" class="btn btn-danger btn-md">Cancel</button></a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
					<div class="col-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>To add a new user to the system, fill in the details to the left, choose their respective user level and which department tools they can access.</p>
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