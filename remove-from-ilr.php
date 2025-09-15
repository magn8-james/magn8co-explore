<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
 get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Remove from ILR</p>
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
                        <h2 class="text-themecolor w600"><b>Remove from ILR</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Remove from ILR</li>
                            </ol>
							
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
								<div class="row align-items-center">
									<div class="col-7 text-left">
										<h4 class="card-title">ILR Learners</h4>
										<h6 class="card-subtitle">Below is a list of the Learners added to the ILR.</h6>
									</div>
									<div class="col-5 text-right">

									</div>
								</div>
								
                                <div class="table-responsive m-t-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                         <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
												<th>Aim</th>
												<th>Start Date</th>
												<th>Actual End Date</th>
                                                <th>Added to ILR</th>												
												<th></th>
                                            </tr>
                                        </thead>
                                       <tbody>
											<?php 
                                            $apps = $scdb->get_results("SELECT * FROM on_ilr");
                                            foreach($apps as $app){
                                                $cus = getCustomer($app->learnerID);
												$onAim = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$app->ID."' AND active = '1'");
												foreach($onAim as $oa){
													$aimName = $scdb->get_results("SELECT * FROM our_aims WHERE aimRef = '".$oa->LearnAimRef."'", ARRAY_A)[0];
											?>
                                            <tr>
                                            	<td><?php echo $cus['firstName']." ".$cus['lastName'];?></td>
												<td><?php echo $cus['emailAddress'];?></td>
												<td><?php echo $cus['tel'];?></td>
												<td><?php echo $aimName['aimName'];?></td>
												<td><?php echo date('d/m/Y',strtotime($oa->startDate));?></td>
												<td><?php echo date('d/m/Y',strtotime($oa->LearnActEndDate));?></td>												
												<td><?php echo date('d/m/Y',strtotime($app->dateUpdated));?></td>
												<td align="center"><a href="deactivate-ilr-aim.php?aid=<?php echo $oa->ID;?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Learner Aim" ><i class="fas fa-check-circle fa-lg"></i></a></td>
                                            </tr>
											<?php }} ?>											
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?> 
        </footer>
    </div>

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
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
    	$(function() {
			$('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>