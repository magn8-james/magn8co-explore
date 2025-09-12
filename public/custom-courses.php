<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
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
            <p class="loader__label">Added Courses</p>
        </div>
    </div>
	
    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Courses");
                bread_button("Add Course", "add-custom-course.php", "fa-plus");
                close_breadcrumbs();
            ?>
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Course Name</th>
                                                <th>Course Description</th>
                                                <th>Modules</th>
												<th>Learners</th>
												<th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php 
                                                if ($aul == "6")
                                                {
                                                    $courses = $scdb->get_results("SELECT DISTINCT cc.ID FROM custom_courses cc LEFT JOIN learner_custom_courses lcc ON lcc.courseID = cc.ID LEFT JOIN admin_users au ON lcc.staffID = au.userID WHERE cc.active = 1 AND au.iqa = '" . $auid . "' ORDER BY courseName ASC");
                                                }
                                                else
                                                {
                                                    $courses = $scdb->get_results("SELECT ID FROM custom_courses WHERE active = 1 ORDER BY courseName ASC");
                                                }
                                                foreach($courses as $course)
                                                {
                                                    $courseDetails = $scdb->get_row("SELECT * FROM custom_courses WHERE ID = '" . $course->ID . "';");
                                                    $ca = $scdb->get_var("SELECT COUNT(*) FROM custom_course_aims WHERE courseID = '".$course->ID."'");
                                                    $learnerNum = $scdb->get_var("SELECT COUNT(ID) FROM learner_custom_courses WHERE courseID = '" . $course->ID . "';");
											?>											
                                                    <tr>
                                                        <td><?php echo $courseDetails->courseName; ?></td>
                                                        <td><?php echo $courseDetails->courseDescription != "" ? $courseDetails->courseDescription : "No Description"; ?></td>
                                                        <td><?php echo $ca; ?></td>
                                                        <td><?php echo $learnerNum; ?></td>
                                                        <td><a href="view-custom-course.php?ccid=<?php echo $course->ID;?>"><i class="fas fa-search fa-lg"></i></a></td>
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
                    [0, 'desc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>