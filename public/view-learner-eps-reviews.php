<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");

$links = $scdb->get_results("SELECT * FROM eps_learner_course_links WHERE learnerCourseID = '" . $learnerCourse->ID . "';");

?>

<div class="mt-2">
    <?php
        $table = new simpleTable("employerReviews");
        $employerID = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");
        
        $table->setHeaders(["Review", "Taken On", "Signature"]);
        $table->setQuery("SELECT lr.*, r.name AS reviewName, '" . $learnerCourse->ID . "' AS cid
            FROM learner_eps_reviews lr 
            LEFT JOIN eps_course_reviews r ON lr.reviewType = r.ID
            WHERE lr.courseID = '" . $learnerCourse->courseID . "'
            AND lr.learnerID = '" . $learnerCourse->learnerID . "'
            AND lr.employerPresent = 2
            AND r.type = 1
        ;");

        $table->setPageControl();
        $table->setLengthControl();
        $table->setSort(0, "ASC");
        $table->setEmptyText("There are no reviews that match your criteria");
        $table->setLengthControlText("Review");
        $table->setLengthOptions([0, 10, 25, 50, 100]);

        $table->setMappings(function ($record) use ($scdb)
        {
            $takenAt = date("jS M Y", $record->takenAt);

            $status = $record->employerSignature == "" ? "<a href='employer-sign-review.php?id=" . $record->ID . "&cid=" . $record->cid . "'><button class='btn btn-md btn-success'>Sign Review</button></a>" : "Signed";

            return [
                [$record->reviewName, $takenAt, $status],
                [$record->reviewName, $record->takenAt, $status]
            ];
        });

        $table->buildTable();
    ?>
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
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
</body>
</html>