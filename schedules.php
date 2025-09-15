<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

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
            <p class="loader__label">View Schedules</p>
        </div>
    </div>
	
    <div id="main-wrapper">
        <?php 
		    get_topbar();
            get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Schedules");
                    bread_button("Create Schedule", "edit-schedule.php", "fa-calendar");
                    close_breadcrumbs();
                ?>
				
				<!--- PAGE CONTENT --->
				
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                         <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Length</th>
                                                <th>Sessions</th>
												<th>Courses</th>
                                            </tr>
                                        </thead>
                                       <tbody>
											<?php 
                                                $schedules = $scdb->get_results("SELECT * FROM schedules;");
                                                foreach($schedules as $schedule)
                                                {
                                                    $sessionCount = unserialize($schedule->sessions);
                                                    $sessionCount = $sessionCount != false ? count($sessionCount) : "No Sessions";
                                                    $courseCount = $scdb->get_var("SELECT COUNT(*) FROM courses WHERE scheduleID = '" . $schedule->ID . "';");
											?>
                                                    <tr>
                                                        <td><a href="edit-schedule.php?id=<?php echo $schedule->ID; ?>"><?php echo $schedule->title; ?></a></td>
                                                        <td><?php echo $schedule->length; ?></td>
                                                        <td><?php echo $sessionCount; ?></td>
                                                        <td><?php echo $courseCount; ?></td>
                                                    </tr>
											<?php 
                                                } 
                                            ?>											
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