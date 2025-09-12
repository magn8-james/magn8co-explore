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
            <p class="loader__label">View HMP Learners</p>
        </div>
    </div>
	
    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    $crumbs = array("Home=index.php", "View HMP Learners");
                    echo get_breadcrumbs("View HMP Learners", $crumbs); 
                ?> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title">View Latest Learners</h4>
                                <h6 class="card-subtitle">Below is a list of the last 100 HMP Learners added to the system.</h6>
                                <div class="table-responsive mt-2">
                                    <table id="example" class="table display table-bordered table-striped">
                                         <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>										
												<th>Course</th>
												<th>Tools</th>
                                            </tr>
                                        </thead>
                                       <tbody>
											<?php 
                                            $apps = $scdb->get_results("SELECT * FROM prison_leads ORDER BY ID DESC LIMIT 100");
                                            foreach($apps as $app)
                                            {
                                                $courseID = $scdb->get_row("SELECT courseID FROM learner_prison_courses WHERE learnerID = " . $app->ID . ";")->courseID;
                                                $course = $scdb->get_row("SELECT courseName FROM prison_courses WHERE ID = " . $courseID . ";")->courseName;
												if($app->statusUpdate > '2000-12-12'){
													$ud = date('d-m-Y',strtotime($app->statusUpdate));
												} else {
													$ud = '';
												}
											?>
                                            <tr>
                                            	<td><?php echo $app->firstName." ".$app->lastName; ?></td>
												<td><?php echo $app->emailAddress; ?></td>
												<td><?php echo $app->tel; ?></td>											
												<td><?php echo $course; ?></td>
												<td align="center"><a href="view-hmp-learner.php?id=<?php echo $app->ID;?>" title="view profile"><i class="fas fa-search fa-lg"></i></a></td>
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