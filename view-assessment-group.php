<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$gid = isset($_GET['gid']) ? $_GET['gid'] : 0;
$s = isset($_GET['s']) ? $_GET['s'] : 'upcoming';
$ass = $scdb->get_results("SELECT * FROM classes WHERE ID = '".$gid."'", ARRAY_A)[0];
$ad = date('jS M Y',strtotime($ass['assessmentDate']));
$at = date('h:ia',strtotime($ass['assessmentDate']));
$centre = $scdb->get_results("SELECT * FROM assessment_centres WHERE ID = '".$id."'", ARRAY_A)[0];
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
            <p class="loader__label">Assessment Session</p>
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
                        <h2 class="text-themecolor w600"><b>Assessment Session</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
								<li class="breadcrumb-item"><a href="assessment-centres.php">All Centres</a></li>
								<li class="breadcrumb-item"><a href="view-assessment-centre.php?s=<?php echo $s;?>&id=<?php echo $id;?>">View Assessment Centre</a></li>
                                <li class="breadcrumb-item active">Assessment Session</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">								
								<div class="row" style="background: #edf1f5;padding: 10px;">                                    
                                    <div class="col-12 col-md-4">
                                       <h3><strong><?php echo $centre['name'];?></strong></h3>
										<p><?php echo nl2br($centre['address']);?></p>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        &nbsp;
                                    </div>
									<div class="col-12 col-md-4 text-right">
                                        <h3><strong><?php echo $ad."<br>".$at;?></strong></h3>
                                    </div>
                                </div>
								
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Email Address</th>
                                                <th>Contact Tel</th>
												<th>Assessor Note</th>
                                                <th>Attended</th>
												<th>Mark Attendance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php 
											$leads = $scdb->get_results("SELECT ca.*, l.firstName, l.lastName, l.emailAddress, l.tel, l.ID FROM class_attendance ca LEFT JOIN leads l ON l.ID = ca.leadID WHERE classID = '".$gid."'");
											foreach($leads as $lead){
												
												$attended = $lead->attended;												
												if($attended == '1'){
													$att = 'Yes';
													$style= 'style="background:#d4f1de;"';	
												} elseif($attended == '2'){
													$att = 'No';
													$style= 'style="background:#f1d4d4;"';						
												} else {
													$att = '';
													$style = '';
												}

											?>
											
											<tr <?php echo $style;?>>
												<td><?php echo $lead->firstName." ".$lead->lastName;?></td>
												<td><?php echo $lead->emailAddress;?></td>
												<td><?php echo $lead->tel;?></td>
												<td><?php echo $lead->note;?></td>
												<td><?php echo $att;?></td>
												<td>
													<a href="class-mark-register.php?attended=1&cid=<?php echo $lead->ID;?>&gid=<?php echo $gid;?>&id=<?php echo $id;?>&s=<?php echo $s;?>" style="color: forestgreen;cursor: pointer;" title="Turn off Cases">
														<i class="fas fa-check-circle fa-lg"></i>
													</a>
													<a href="class-mark-register.php?attended=2&cid=<?php echo $lead->ID;?>&gid=<?php echo $gid;?>&id=<?php echo $id;?>&s=<?php echo $s;?>" style="color: red;" title="Turn On Cases">
														<i class="fas fa-ban fa-lg ml-4"></i>
													</a>
												</td>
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
                    [0, 'desc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>