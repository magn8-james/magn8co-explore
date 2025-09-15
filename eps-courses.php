<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
include 'inc/simple-table.php'; 

if ($aul == "19")
{
    $iqaMonitoringRecord = $scdb->get_row("SELECT courses FROM iqa_monitoring WHERE iqaID = '" . $auid . "'");
    $selectedCourses = [];
    if ($iqaMonitoringRecord) 
    {
        $selectedCourses = unserialize($iqaMonitoringRecord->courses);
    }

    $courseIDs = implode(",", $selectedCourses);

    $tutorIDs = $scdb->get_col("
        SELECT DISTINCT tutorID 
        FROM iqa_monitoring 
        WHERE iqaID = '" . $auid . "'
    ");

    $tutorIDsString = implode(',', $tutorIDs);

    $query = "
        SELECT DISTINCT cc.ID, cc.*
        FROM eps_courses cc 
        LEFT JOIN learner_eps_courses lcc ON lcc.courseID = cc.ID 
        LEFT JOIN admin_users au ON lcc.staffID = au.userID 
        WHERE cc.active = 1 
        AND cc.ID IN (" . $courseIDs . ")
        AND lcc.staffID IN (" . $tutorIDsString . ")
        ORDER BY cc.courseName ASC
    ";
}
else if ($aul == "22")
{
    $employerID = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");

    $query = "SELECT DISTINCT c.ID, c.*
        FROM leads l
        LEFT JOIN learner_eps_courses lec ON lec.learnerID = l.ID
        LEFT JOIN eps_courses c ON c.ID = lec.courseID
        WHERE c.active = 1
        AND l.employerID = '" . $employerID . "'
        ORDER BY c.courseName ASC
    ";
}
else
{
    $query = "SELECT * FROM eps_courses WHERE active = 1 ORDER BY courseName ASC";
}

get_header_top(); 
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="dist/css/simple-table.css" rel="stylesheet">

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
                    if ($aul != 22)
                    {
                        bread_button("Add Course", "edit-eps-course.php", "fa-plus");
                    }
                    close_breadcrumbs();
                ?>

                <?php
                    $table = new simpleTable("epsCourses");

                    $table->setHeaders(["Name", "Description", "Length", "Modules", "Learners"]);
                    $table->setQuery($query);

                    $table->setPageControl();
                    $table->setLengthControl();
                    $table->setSearchable();
                    $table->setFullSort();
                    $table->setSort(0, "ASC");
                    $table->setEmptyText("There are no courses that match your criteria");
                    $table->setLengthControlText("Course");
                    $table->setLengthOptions([0, 10, 25, 50, 100]);

                    $table->setMappings(function ($record) use ($scdb)
                    {
                        $title = "<a href='view-eps-course.php?ccid=" . $record->ID . "'><strong>" . $record->courseName . "</strong></a>";
                        $description = $record->courseDescription != "" ? $record->courseDescription : "No Description";

                        $moduleCount = $scdb->get_var("SELECT COUNT(*) FROM eps_course_modules WHERE courseID = '" . $record->ID . "';");
                        $learnerNum = $scdb->get_var("SELECT COUNT(ID) FROM learner_eps_courses WHERE courseID = '" . $record->ID . "';");

                        return [
                            [$title, $description, $record->courseLength . " Days", $moduleCount, $learnerNum],
                            [$record->courseName, $description, $record->courseLength, $moduleCount, $learnerNum]
                        ];
                    });

                    $table->buildTable();
                ?>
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