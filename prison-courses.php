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
                    $crumbs = array("Home=index.php", "HMP Courses");
                    $buttons = array("Build a Course=fa-user-plus=add-prison-course.php");
                    echo get_breadcrumbs("HMP Courses", $crumbs, $buttons); 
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
                                                <th>Number of Aims</th>
												<th>Available Cohorts</th>
												<th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php 
                                                $courses = $scdb->get_results("SELECT * FROM prison_courses WHERE active = 1 ORDER BY courseName ASC");
                                                foreach($courses as $course)
                                                {
                                                    $ca = $scdb->get_var("SELECT COUNT(*) FROM prison_course_aims WHERE courseID = '".$course->ID."'");
                                                    $ch = $scdb->get_var("SELECT COUNT(*) FROM prison_course_cohorts AS c, prison_cohort_aims AS a WHERE c.ID = a.cohortID AND c.courseID = '".$course->ID."' AND a.end_date >= '".date('Y-m-d')."' And c.active = 1");
											?>											
                                                    <tr>
                                                        <td><?php echo $course->courseName;?></td>
                                                        <td><?php echo $course->courseDescription;?></td>
                                                        <td><?php echo $ca?></td>
                                                        <td><?php echo $ch?></td>
                                                        <td><a href="view-prison-course.php?ccid=<?php echo $course->ID;?>"><i class="fas fa-search fa-lg"></i></a></td>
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