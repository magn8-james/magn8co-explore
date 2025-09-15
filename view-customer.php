<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$s = getStatus();
$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateStatus'] == 'updateStatus') {
	if($_POST['status'] == 10){
		$assessDate = isset($_POST['assessment_date']) ? $_POST['assessment_date'] : '';
		$assessLocation = isset($_POST['assessment_location']) ? $_POST['assessment_location'] : '';
		$updated = $scdb->query("UPDATE leads SET status = '".$_POST['status']."', statusUpdate = '".date('Y-m-d G:i:s')."', assessmentDate = '".$assessDate."', assessmentLocation = '".$assessLocation."' WHERE ID = '".$cus['ID']."'");	
		
		
	} elseif($_POST['status'] == 11){
		$archiveReason = isset($_POST['archive_reason']) ? $_POST['archive_reason'] : '';
		$updated = $scdb->query("UPDATE leads SET status = '".$_POST['status']."', statusUpdate = '".date('Y-m-d G:i:s')."', archiveReason = '".$archiveReason."' WHERE ID = '".$cus['ID']."'");	
	} else {
		$updated = $scdb->query("UPDATE leads SET status = '".$_POST['status']."', statusUpdate = '".date('Y-m-d G:i:s')."' WHERE ID = '".$cus['ID']."'");
	}
   	
	$inserted = $scdb->insert('status_history',['leadID' => $cus['ID'], 'status' => $_POST['status'], 'userID' => $auid]);
	$s = $_POST['status'];
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addNote'] == 'addNote') {
	$inserted = $scdb->insert('customer_notes',['leadID' => $cus['ID'], 'note' => $_POST['note'], 'userID' => $auid]);
}
$cus = getCustomer();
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
            <p class="loader__label">View Customer</p>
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
                        <h2 class="text-themecolor w600"><b><?php echo $cus['firstName']." ".$cus['lastName'];?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="view-customers.php?s=<?php echo $s;?>">Customers by Status</a></li>
                                <li class="breadcrumb-item active">Customer View</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
								<div class="row mt-4">
									<div class="col">
										<h4 class="card-title section_title">Customer Details</h4>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Name: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['firstName']." ".$cus['lastName'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Email: </b>
											</div>
											<div class="col-8">
												<a href="mailto:<?php echo $cus['emailAddress'];?>"><?php echo $cus['emailAddress'];?></a>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Contact Tel: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['tel'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Date of Birth: </b>
											</div>
											<div class="col-8">
												<?php echo date('d/m/Y',strtotime($cus['dob']));?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Older than 19 on 31st Aug: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['older19'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Address 1: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['address1'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Postcode: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['postcode'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>UK Resident: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['ukRes'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Claiming Benefits: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['benefits'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Employment Status: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['empStatus'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Unspent Criminal Convictions: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['criminal'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Interested In: </b>
											</div>
											<div class="col-8">
												<?php $iis = $scdb->get_results("SELECT * FROM programmes WHERE active = 1 ORDER BY programme ASC;", ARRAY_A);
                                                    $programmes = unserialize($cus['interestedIn']);
                                                    foreach ($iis as $i => $ii) { 														
														$show_ii = in_array($ii['ID'], $programmes) ? $ii['programme']."<br>" : '';
														echo $show_ii;
													} ?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Training Centre: </b>
											</div>
											<div class="col-8">
												<?php 
												$location = $scdb->get_results("SELECT * FROM locations WHERE ID = '".$cus['location']."'", ARRAY_A)[0];
												echo $location['location'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Date Added: </b>
											</div>
											<div class="col-8">
												<?php echo date('jS M Y',strtotime($cus['dateAdded']));?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Referral Email: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['referralEmail'];?>
											</div>
										</div>
										<hr>
										<div class="row mt-3 align-items-center">
											<div class="col-4">
												<b>Referral Location: </b>
											</div>
											<div class="col-8">
												<?php echo $cus['referralLocation'];?>
											</div>
										</div>
										<hr>
										<a href="edit-eoi-details.php">
											<button type="button" class="btn btn-info btn-lg waves-effect waves-light mt-3">Edit EOI Details</button>
										</a>
									</div>
									<div class="col">
										<h4 class="card-title section_title">Customer Status</h4>
										<div class="row mt-3 align-items-center">
											<div class="col-12">
												<b>Current status: </b>
											</div>
										</div>
										<form method="post">
											<select name="status" class="form-control" id="status">
												<?php $statuses = $scdb->get_results("SELECT * FROM user_status ORDER BY ID ASC");
												foreach ($statuses as $stat){?>
												<option value="<?php echo $stat->ID;?>" <?php if($stat->ID == $cus['status']){?>selected<?php } ?>><?php echo $stat->status;?></option>
												<?php } ?>
											</select>
											<script>
                                            $("#status").change(function() {
                                                if ($(this).val() == 10) {
                                                    $("#course_deets").removeClass('hidden');
                                                } else {
                                                    $("#course_deets").addClass('hidden');
                                                }  
												if ($(this).val() == 11) {
                                                    $("#archive_reason").removeClass('hidden');
                                                } else {
                                                    $("#archive_reason").addClass('hidden');
                                                }  
                                            });
                                          	</script>
											<div id="course_deets" <?php if($cus['status'] != 10){?>class="hidden"<?php } ?>>
												<label for="tel" class="control-label mt-3"><b>Assessment Date:</b></label>                                                  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                    <input type="date" name="assessment_date" class="form-control" value="<?php echo $cus['assessmentDate'];?>" id="tel" placeholder="Select Date">
                                                </div>
												
												<label for="tel" class="control-label mt-3 mb-2"><b>Assessment Location:</b></label>                                                  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                    <input type="text" name="assessment_location" class="form-control" value="<?php echo $cus['assessmentLocation'];?>" id="tel" placeholder="Assessment Location">
                                                </div>
											</div>
											
											<div id="archive_reason" <?php if($cus['status'] != 11){?>class="hidden"<?php } ?>>
												<label for="tel" class="control-label mt-3"><b>Archive Reason:</b></label>                                                  
                                                <div class="input-group mb-4">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map-signs"></i></span></div>
                                                    <select name="archive_reason" class="form-control" id="arc_reason">
														<option value="" selected>please select...</option>
                                                        <?php $reasons = $scdb->get_results("SELECT * FROM archive_reasons ORDER BY ID ASC");
                                                        foreach ($reasons as $reason){?>
                                                        <option value="<?php echo $reason->ID;?>" <?php if($reason->ID == $cus['archiveReason']){?>selected<?php } ?>><?php echo $reason->reason;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>

											</div>
											
											<div class="form-group row mt-3">
                                                <div class="col-sm-9">
                                                    <button type="submit" name="updateStatus" value="updateStatus" class="btn btn-info btn-lg waves-effect waves-light">Update Status</button>
                                                </div>
                                            </div>
										</form>
										
										<h4 class="card-title section_title mt-5">Status History</h4>
										<div class="row mt-3 align-items-center">
											<div class="col-3">
												<b>Date: </b>
											</div>
											<div class="col-6">
												<b>Status: </b>
											</div>
											<div class="col-3">
												<b>User: </b>
											</div>
										</div>
										<hr>
										<?php $stat_h = $scdb->get_results("SELECT * FROM status_history WHERE leadID = '".$cus['ID']."' ORDER BY ID DESC");
										foreach($stat_h as $sh){?>
										<div class="row mt-3 align-items-center">
											<div class="col-3">
												<?php echo date('d/m/Y',strtotime($sh->changeDate));?>
											</div>
											<div class="col-6">
												<?php $status = $scdb->get_results("SELECT * FROM user_status WHERE ID = '".$sh->status."'", ARRAY_A)[0];
												echo $status['status'];?>
											</div>
											<div class="col-3">
												<?php 
												if($sh->userID == 0){ $username = "Initial Insert"; } else {
												$users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$sh->userID."'", ARRAY_A)[0];
												$username = $users['firstName']." ".$users['lastName'];	
												}
												echo $username;?>																
											</div>
										</div>
										<hr>
										<?php } ?>
										
									</div>
									<div class="col">
										<h4 class="card-title section_title">Add Notes</h4>
										<div class="row mt-3 align-items-center">
											<div class="col-12">
												<b>Add a Note: </b>
											</div>
										</div>
										<form method="post">
											<textarea name="note" class="form-control" rows="3"></textarea>
											<div class="form-group row mt-3">
                                                <div class="col-sm-9">
                                                    <button type="submit" name="addNote" value="addNote" class="btn btn-info btn-lg waves-effect waves-light">Add Note</button>
                                                </div>
                                            </div>
										</form>
										
										<h4 class="card-title section_title mt-4">Customer Notes</h4>
										<?php $notes = $scdb->get_results("SELECT * FROM customer_notes WHERE leadID = '".$cus['ID']."' ORDER BY ID DESC");
										foreach($notes as $note){?>
										
                                        <div class="col-12">
                                            <?php echo $note->note;?>
                                        </div>
										<div class="row mt-3 align-items-center">
											<div class="col-12 text-right">
												<?php 
												$users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$note->userID."'", ARRAY_A)[0];
												$username = $users['firstName']." ".$users['lastName'];	
												echo $username;?> - <?php echo date('d/m/Y', strtotime($note->dateAdded));?>																
											</div>
										</div>
										<hr>
										<?php } ?>
									</div>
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