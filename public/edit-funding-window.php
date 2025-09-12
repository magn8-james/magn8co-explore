<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$fid = getFID();
$fun = getFunder();
$funw = $scdb->get_results("SELECT * FROM funding_windows WHERE ID = '".$id."'", ARRAY_A)[0];
$fw = $scdb->get_var("SELECT SUM(window_value) FROM funding_windows WHERE fid = '".$fid."' AND ID != '".$id."'");
if(!$fw){$fw = 0;}
$all_fund = $fun['contract_value'];
$remaining = $all_fund - $fw;


if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_window'] == 'add_window') {
	if($_POST['window_value'] > $remaining){
		$fail = 1;
		$fail_copy = 'You cannot assign more than the available contract amount';
	} else {	
		$updated = $scdb->query("UPDATE funding_windows SET window_value = '".$_POST['window_value']."', start_date = '".$_POST['start_date']."', end_date = '".$_POST['end_date']."' WHERE ID = '".$id."'");
		header('Location: view-funder.php');
	}
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
		
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Funding Window</p>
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
                        <h2 class="text-themecolor w600">Edit a Funding Window</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="funders.php">Funders</a></li>
								<li class="breadcrumb-item"><a href="view-funder.php">View Funder</a></li>
                                <li class="breadcrumb-item active">Edit a Funding Window</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Edit Funding Window</h4>
								<?php 
								if($fail==1){?>
								<div class="fail_bg">
									<?php echo $fail_copy;?>
								</div>
								<?php } elseif($fail==2){?>
								<div class="more_bg">
									<?php echo $fail_copy;?>
								</div>	
								<?php } ?>
                                <form class="form-horizontal p-t-20" method="post">
									<h4>Available Contract Value to Assign: &pound;<?php echo number_format($remaining,2);?></h4>
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Assign Funding Amount</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="window_value" value="<?php echo $funw['window_value'];?>" placeholder="1000000.00" required>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Window Start Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" class="form-control" name="start_date" value="<?php echo $funw['start_date'];?>">
                                            </div>
											<label for="tel" class="control-label mt-4">Window End Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" class="form-control" name="end_date" value="<?php echo $funw['end_date'];?>">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="add_window" value="add_window" class="btn btn-info btn-lg waves-effect waves-light">Edit Funding Window</button> <a href="del-funding-window.php?id=<?php echo $id;?>"><button type="button" class="btn btn-danger btn-lg">Delete Window</button></a> <a href="view-funder.php"><button type="button" class="btn btn-primary btn-lg">Cancel</button></a>
                                        </div>
                                    </div>
								</div>
							</div>							
                        </form>

                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>Edit the start / end dates of the Window and the funding amount using the form provided, which is pre-populated with the current values.</p>
								<p><strong>Things to Note</strong></p>
								<p>You cannot add a greater value than you have available.  If you are wanting to increase a windows value and all the contract value is already assigned, you must first reduce another funding windows value to allow.</p>
								<p>To remove this funding window, click the delete button</p>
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