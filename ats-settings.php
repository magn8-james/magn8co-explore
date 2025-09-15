<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 


if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_status'] == 'add_status') {
   $inserted = $scdb->insert('interview_status', ['status' => $_POST['status']]);
	header('Location: #interview_status');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_job_status'] == 'add_job_status') {
   $inserted = $scdb->insert('job_status', ['status' => $_POST['status']]);
	header('Location: #job_status');
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_trade'] == 'add_trade') {
   $inserted = $scdb->insert('trades', ['trade' => $_POST['trade']]);
	header('Location: #trades');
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
            <p class="loader__label">ATS Settings</p>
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
                        <h2 class="text-themecolor w600">ATS Settings</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">ATS Settings</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                       
						
						<div class="card" id="interview_status">
                            <div class="card-body">
								<h4 class="card-title section_title">Interview Statuses</h4>
                                <h6 class="card-subtitle mt-4">Add a status below to be used when managing interviews.</h6>
								<div class="col-12 p-0 d-flex">
									<div class="col-5">
										 <form class="form-horizontal" method="post">
											<p>Status*</p>
                                            <div class="form-group row mt-3">                                                
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="status" class="form-control" id="supplier" placeholder="Status Name" required>
                                                </div>
                                            </div>
											<div class="form-group row m-b-0">
                                            	<button type="submit" name="add_status" value="add_status" class="btn btn-info btn-lg waves-effect waves-light">Add Status</button>
                                          	</div>
										</form>
									</div>
									<div class="col-6 offset-1 added-settings">
										<h4><b>Added Statuses</b></h4>
										
										<table width="100%">
											<?php 
                                            $sts = $scdb->get_results("SELECT * FROM interview_status ORDER BY status ASC");
                                            foreach($sts as $st){?>
											<tr>
												<td width="90%"><?php echo $st->status;?></td>
												<td align="center"><?php if($st->active == 1){?><a href="deactivate-interview-status.php?id=<?php echo $st->ID;?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Status" ><i class="fas fa-check-circle fa-lg"></i></a><?php } else {?><a href="activate-interview-status.php?id=<?php echo $st->ID;?>" style="color: red;" title="Activate Status"><i class="fas fas fa-ban fa-lg"></i></a><?php } ?></td>
											</tr>
											<tr>
												<td colspan="2" class="hrs"></td>
											</tr>
											<?php } ?>
										</table>	
									</div>
								</div>
                            </div>
                        </div>
						
						<div class="card" id="job_status">
                            <div class="card-body">
								<h4 class="card-title section_title">Job Statuses</h4>
                                <h6 class="card-subtitle mt-4">Add a status below to be used when adding and managind jobs.</h6>
								<div class="col-12 p-0 d-flex">
									<div class="col-5">
										 <form class="form-horizontal" method="post">
											<p>Status*</p>
                                            <div class="form-group row mt-3">                                                
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="status" class="form-control" id="supplier" placeholder="Status Name" required>
                                                </div>
                                            </div>
											<div class="form-group row m-b-0">
                                            	<button type="submit" name="add_job_status" value="add_job_status" class="btn btn-info btn-lg waves-effect waves-light">Add Status</button>
                                          	</div>
										</form>
									</div>
									<div class="col-6 offset-1 added-settings">
										<h4><b>Added Statuses</b></h4>
										
										<table width="100%">
											<?php 
                                            $sts = $scdb->get_results("SELECT * FROM job_status ORDER BY status ASC");
                                            foreach($sts as $st){?>
											<tr>
												<td width="90%"><?php echo $st->status;?></td>
												<td align="center"><?php if($st->active == 1){?><a href="deactivate-job-status.php?id=<?php echo $st->ID;?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Status" ><i class="fas fa-check-circle fa-lg"></i></a><?php } else {?><a href="activate-job-status.php?id=<?php echo $st->ID;?>" style="color: red;" title="Activate Status"><i class="fas fas fa-ban fa-lg"></i></a><?php } ?></td>
											</tr>
											<tr>
												<td colspan="2" class="hrs"></td>
											</tr>
											<?php } ?>
										</table>	
									</div>
								</div>
                            </div>
                        </div>
					
						
						<div class="card" id="trades">
                            <div class="card-body">
								<h4 class="card-title section_title">Job Roles</h4>
                                <h6 class="card-subtitle mt-4">Add a job role below to be used when adding a candidate.</h6>
								<div class="col-12 p-0 d-flex">
									<div class="col-5">
										 <form class="form-horizontal" method="post">
											<p>Job Roles*</p>
                                            <div class="form-group row mt-3">                                                
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                    <input type="text" name="trade" class="form-control" id="trade" placeholder="eg. Javascript Developer" required>
                                                </div>
                                            </div>
											<div class="form-group row m-b-0">
                                            	<button type="submit" name="add_trade" value="add_trade" class="btn btn-info btn-lg waves-effect waves-light">Add Role</button>
                                          	</div>
										</form>
									</div>
									<div class="col-6 offset-1 added-settings">
										<h4><b>Added Job Roles</b></h4>
										
										<table width="100%">
											<?php 
                                            $sts = $scdb->get_results("SELECT * FROM trades ORDER BY trade ASC");
                                            foreach($sts as $st){?>
											<tr>
												<td width="90%"><?php echo $st->trade;?></td>
												<td align="center"><?php if($st->active == 1){?><a href="deactivate-trade.php?id=<?php echo $st->ID;?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Trade" ><i class="fas fa-check-circle fa-lg"></i></a><?php } else {?><a href="activate-trade.php?id=<?php echo $st->ID;?>" style="color: red;" title="Activate Trade"><i class="fas fas fa-ban fa-lg"></i></a><?php } ?></td>
											</tr>
											<tr>
												<td colspan="2" class="hrs"></td>
											</tr>
											<?php } ?>
										</table>	
									</div>
								</div>
                            </div>
                        </div>

                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>Use the forms on this page to populate the dropdowns throughout the ATS system.</p>
								<h3><b>What are the Icons?</b></h3>
								<p>A greeen icon shows that the added list item is active and is avaiable to select, a red icon is a deactivated item, and unable to be selected.</p>
								<p>To activate/deactivate an item, simply click on the icon.</p>								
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