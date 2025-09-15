<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Added Courses</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Courses");
                    bread_button("Create Course", "edit-course.php", "fa-plus");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Course Name</th>
                                                <th>Number of Aims</th>
                                                <th>Available Cohorts</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $courses = $scdb->get_results("SELECT * FROM courses WHERE active = 1 ORDER BY courseName ASC");

                                                foreach ($courses as $course) 
                                                {
                                                    $ca = $scdb->get_var("SELECT COUNT(*) FROM course_aims WHERE courseID = '" . $course->ID . "'");
                                                    
                                                    $activeCohorts = 0;
                                                    $cohorts = $scdb->get_col("SELECT ID FROM course_cohorts WHERE courseID = '" . $course->ID . "';");
                                                    foreach ($cohorts as $cohort) 
                                                    {
                                                        $aims = $scdb->get_results("SELECT start_date, end_date FROM cohort_aims WHERE cohortID = '" . $cohort . "';");
                                                        foreach ($aims as $aim) 
                                                        {
                                                            $activeCohorts += strtotime($aim->start_date) < time() && (strtotime($aim->end_date) + 86400) >= time() ? 1 : 0;
                                                        }
                                                    }
                                            ?>
                                                    <tr>
                                                        <td><?= $course->courseName; ?></td>
                                                        <td><?= $ca; ?></td>
                                                        <td><?= $activeCohorts; ?></td>
                                                        <td>
                                                            <a href="view-course.php?tcid=<?= $course->ID; ?>"><i class="fas fa-search fa-lg"></i></a> &nbsp;
                                                            <a href="edit-course.php?tcid=<?= $course->ID; ?>"><i class="fas fa-pencil-alt fa-lg"></i></a> &nbsp;
                                                            <?php
                                                                if ($aul == 1) 
                                                                {
                                                            ?>
                                                                    <a href="del-course.php?tcid=<?= $course->ID; ?>"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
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
            <?php include("inc/footer-text.php"); ?>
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