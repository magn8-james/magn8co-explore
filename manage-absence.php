<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['update_absence'] == "update_absence") {
    $note = isset($_POST['note']) ? addslashes($_POST['note']) : "";
    $outcome = isset($_POST['outcome']) ? addslashes($_POST['outcome']) : "";
    $return = isset($_POST['return']) ? strtotime($_POST['return']) : "";
    $inserted = $scdb->insert(
        "customer_notes",
        [
            "leadID" => $lid,
            "note" => $note,
            "userID" => $auid
        ]
    );

    if ($outcome == "sick" || $outcome == "other") {
        $inserted = $scdb->insert(
            "customer_notes",
            [
                "leadID" => $lid,
                "note" => "Learner confirmed they expect to return to learning on the " . date("jS F") . ".",
                "userID" => $auid
            ]
        );
    }

    if ($outcome == "withdrawn" || $outcome = "contactWithdrawn") {
        $inserted = $scdb->insert(
            "flags",
            [
                "subjectID" => $lid,
                "subjectType" => "learner",
                "flagType" => 2,
                "flagTime" => time()
            ]
        );
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Manage Absence</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Manage Absence");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Session Information</h4>
                                <?php
                                $learnerCourse = $scdb->get_row("SELECT courseID, cohortID FROM learner_courses WHERE learnerID = '" . $lid . "' AND active = 1;");
                                $cohort = $scdb->get_row("SELECT ID, cohortNumber FROM course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");
                                $course = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $learnerCourse->courseID . "';");
                                $flag = $scdb->get_row("SELECT * FROM flags WHERE subjectID = '" . $lid . "' AND subjectType = 'learner' AND flagType = '1';");

                                $attendance = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE learnerID = '" . $lid . "' ORDER BY ID ASC;");
                                $latest = $scdb->get_var("SELECT sessionType FROM cohort_aim_register WHERE learnerID = '" . $lid . "' AND attended = 'Unauthorised' ORDER BY ID DESC LIMIT 1;");
                                ?>
                                <div class="row">
                                    <div class="col-4"><strong>Course Name:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $course; ?></div>
                                </div>
                                <hr class="my-2">
                                <div class="row">
                                    <div class="col-4"><strong>Cohort Number:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $cohort->cohortNumber; ?></div>
                                </div>
                                <hr class="my-2">
                                <div class="row">
                                    <div class="col-4"><strong>Session Type:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $latest; ?></div>
                                </div>
                                <hr class="my-2">
                                <div class="row">
                                    <div class="col-4"><strong>Marked at:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo date("jS F \a\\t H:i", $flag->flagTime); ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Attendance History</h4>
                                <div class="row">
                                    <div class="col-3"><strong>Date:</strong></div>
                                    <div class="col-3"><strong>Session:</strong></div>
                                    <div class="col-3"><strong>Length:</strong></div>
                                    <div class="col-3"><strong>Attendance:</strong></div>
                                </div>
                                <?php
                                foreach ($attendance as $record) {
                                ?>
                                    <hr class="my-2">
                                    <div class="row">
                                        <div class="col-3"><?php echo date("jS F Y", strtotime($record->regDate)); ?></div>
                                        <div class="col-3"><?php echo $record->sessionType; ?></div>
                                        <div class="col-3"><?php echo $record->sessionLength . " Hours"; ?></div>
                                        <div class="col-3"><?php echo $record->attended; ?></div>
                                    </div>
                                <?php
                                }

                                if (count($attendance) == 0) {
                                ?>
                                    <hr class="my-2">
                                    <div class="row">
                                        <div class="col-12 text-center">This learner has not been marked on any sessions.</div>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <form method="POST">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Action Absence</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="note" class="col-sm-12 control-label">Circumstances</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-book"></i></span></div>
                                                <textarea type="text" name="note" class="form-control" rows="3" placeholder="Absence details..." required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="outcome" class="col-sm-12 control-label">outcome</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-forward"></i></span></div>
                                                <select name="outcome" class="form-control" id="outcome" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="sick">Contacted - Sick</option>
                                                    <option value="late">Contacted - Late</option>
                                                    <option value="other">Contacted - Other</option>
                                                    <option value="contactWithdrawn">Contacted - Withdrawn</option>
                                                    <option value="withdrawn">No Contact - Withdrawn</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 hidden" id="return">
                                            <label for="return" class="col-sm-12 control-label">Absent until</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <input type="date" name="return" class="form-control">
                                            </div>
                                        </div>
                                        <script>
                                            $("#outcome").change(function() {
                                                $("#return").addClass("hidden");
                                                if ($(this).val() == "sick" || $(this).val() == "other") {
                                                    $("#return").removeClass("hidden");
                                                }
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-md btn-info" name="update_absence" value="update_absence">Update Absence</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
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
</body>

</html>