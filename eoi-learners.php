<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$s = isset($_GET['s']) ? $_GET['s'] : 1;
if($s == 'all'){
	$where = " WHERE (eoi_status != '11' AND eoi_status != 0) ";
	$title = "All Status";
} else {
	$status = $scdb->get_results("SELECT * FROM user_status WHERE ID = $s", ARRAY_A)[0];
	$where = " WHERE eoi_status = '".$s."' ";
	$title = $status['status'];
}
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
            <p class="loader__label">View Learners by Status</p>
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
                        <h2 class="text-themecolor w600"><b>EOI Learners by Status</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Learners by Status</li>
                            </ol>
							<!--<a href="https://eoi.vocationalsolutions.co.uk/startnow/?ls=14" target="_blank"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Add EOI</button></a>-->
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
								<div class="row" style="align-items:flex-start;">
                                    <div class="col-12 col-md-4">
                                        <a href="export-eoi-status-customers.php?s=<?php echo $s;?>">
                                            <button class="btn btn-info btn-md">Export Data</button>
                                        </a>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        &nbsp;
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <h3 class="mt-2">Choose Status</h3>
                                        <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                            <option value="eoi-learners.php?s=all" <?php if($s == 'all'){?>selected<?php } ?>>All Statuses</option>
											<?php
											$alls = $scdb->get_results("SELECT * FROM eoi_status WHERE active = '1' ORDER BY ID ASC");
											foreach($alls as $all){
											?>
                                            <option value="eoi-learners.php?s=<?php echo $all->ID;?>" <?php if($s == $all->ID){?>selected<?php } ?>><?php echo $all->status;?></option>
											<?php } ?>
                                        </select>
                                    </div>
                                </div>
								
								<h4 class="card-title"><?php echo $title;?> Customers </h4>
                                <div class="table-responsive m-t-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Status</th>
                                                <th>Location</th>
												<th>Source</th>
												<th>Assessment Date</th>
												<th>Last Update</th>
												<th>EOI Date</th>
												<th></th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
											<?php 
												$users = $scdb->get_results("SELECT * FROM leads $where ORDER BY ID ASC");
												foreach($users as $user){
													$source = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = '".$user->sourceID."'", ARRAY_A)[0];
													$location = $scdb->get_results("SELECT * FROM locations WHERE ID = '".$user->location."'", ARRAY_A)[0];
													$status = $scdb->get_results("SELECT * FROM eoi_status WHERE ID = '".$user->status."'", ARRAY_A)[0];
													
													
											?>
                                            <tr>
                                            	<td><?php echo $user->firstName." ".$user->lastName;?></td>											
												<td><a href="mailto:<?php echo $user->emailAddress;?>" target="_blank"><?php echo $user->emailAddress;?></a></td>
												<td><?php echo $user->tel;?></td>
												<td><?php echo  $status['status'];?></td>
												<td><?php echo $location['location'];?></td>
												<td><?php echo $source['source'];?></td>
												<?php if($user->assessmentDate >= '2022-10-10'){ $assessDate = date('d-m-Y',strtotime($user->assessmentDate)); } else { $assessDate = ''; }?>
												<td data-order="<?php echo $user->assessmentDate;?>"><?php echo $assessDate;?></td>
												<td data-order="<?php echo $user->eoi_statusUpdate;?>"><?php echo date('d-m-Y',strtotime($user->eoi_statusUpdate));?></td>
												<td data-order="<?php echo $user->dateAdded;?>"><?php echo date('d-m-Y',strtotime($user->dateAdded));?></td>										
												<td><a href="get-learner.php?id=<?php echo $user->ID;?>&s=<?php echo $s;?>"><i class="fas fa-search fa-lg"></i></a>
							<a href="add-learner-account.php?lead=<?php echo $user->ID;?>"><i class="fas fa-user fa-lg"></i></a></td>		
                                            </tr>
											<?php } ?>
											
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