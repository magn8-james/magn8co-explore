<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$tcid = isset($_GET['tcid']) ? $_GET['tcid'] : 0;
$tc = $tcid != 0 ? $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $tcid . "'", ARRAY_A) : [];
$funtype = isset($tc['sof']) ? unserialize($tc['sof']) : [];

$prefix = $tcid != 0 ? "Edit" : "Add";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCourse'] == 'updateCourse') 
{
    $sof = isset($_POST['sof']) ? $_POST['sof'] : [];
    $englishLevel = isset($_POST['englishLevel']) ? (int)$_POST['englishLevel'] : null;
    $mathsLevel = isset($_POST['mathsLevel']) ? (int)$_POST['mathsLevel'] : null;
    $itLevel = isset($_POST['itLevel']) ? (int)$_POST['itLevel'] : null;

    if ($tcid != 0)
    {
        $cohorts = $scdb->get_col("SELECT ID FROM course_cohorts WHERE courseID = '" . $tcid . "';");

        $args = 
        [
            "courseName" => $_POST['courseName'],
            "displayName" => $_POST['displayName'],
            "deliveryType" => $_POST['deliveryType'],
            "sof" => $sof,
            "eportfolio" => $_POST['eportfolio'],
            "englishLevel" => $englishLevel,
            "mathsLevel" => $mathsLevel,
            "itLevel" => $itLevel
        ];
        
        simpleUpdate('courses', $args, ['ID' => $tcid]);

        $courseAims = $scdb->get_col("SELECT aimID FROM course_aims WHERE courseID = '" . $tcid . "';");
        foreach ($courseAims as $aim) 
        {
            if(!in_array($aim, $_POST['courseAims']))
            {
                $deleted = $scdb->query("DELETE FROM course_aims WHERE courseID = '" . $tcid . "' AND aimID = '" . $aim . "';");
            }
        }

        foreach ($_POST['courseAims'] as $aim) 
        {
            if(!in_array($aim, $courseAims))
            {
                $inserted = $scdb->insert("course_aims",
                [
                    "courseID" => $tcid,
                    "aimID" => $aim
                ]);

                foreach ($cohorts as $cohort) 
                {
                    $args = 
                    [
                        'cohortID' => $cohort,
                        'aimID' => $_POST['aim']
                    ];
                    simpleInsert('cohort_aims', $args);
                }
            }
        }
    }
    else
    {
        $args = 
        [
            "courseName" => $_POST['courseName'],
            "displayName" => $_POST['displayName'],
            "deliveryType" => $_POST['deliveryType'],
            "sof" => $sof,
            "eportfolio" => $_POST['eportfolio'],
            "englishLevel" => $englishLevel,
            "mathsLevel" => $mathsLevel,
            "itLevel" => $itLevel
        ];
        
        $newCourse = simpleInsert('courses', $args);
        $tcid = $newCourse->ID;

        if (isset($_POST['courseAims']) && is_array($_POST['courseAims'])) {
            foreach ($_POST['courseAims'] as $aim) {
                $inserted = $scdb->insert("course_aims", [
                    "courseID" => $tcid,
                    "aimID" => $aim
                ]);
            }
        }
        
    }
    
// Reload course data after saving (especially needed for newly created course)
header("Location: view-course.php?tcid=" . $tcid);
exit;
}

$englishLevels = $scdb->get_results("SELECT * FROM subject_levels WHERE type = 0 ORDER BY levelOrder");
$mathsLevels = $scdb->get_results("SELECT * FROM subject_levels WHERE type = 1 ORDER BY levelOrder");
$itLevels = $scdb->get_results("SELECT * FROM subject_levels WHERE type = 2 ORDER BY levelOrder");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label"><?= $prefix; ?> Course</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $prefix . " Course");
                    close_breadcrumbs();
                ?>

                <form class="row" method="POST">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Details</h4>
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Course Name:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="courseName" class="form-control" value="<?= $tc['courseName']; ?>" placeholder="Course Name..." required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Display Name:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="displayName" class="form-control" value="<?= $tc['displayName']; ?>" placeholder="Display Name..." required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Delivery Type:</strong></div>
                                    <div class="col-4">
                                        <select class="form-control" name="deliveryType" id="deliveryType" required>
                                            <option value="" selected>--- Please Select ---</option>
                                            <option value="Bootcamp" <?= $tc['deliveryType'] == "Bootcamp" ? "selected" : null; ?>>Bootcamp</option>
                                            <option value="ASF" <?= $tc['deliveryType'] == "ASF" ? "selected" : null; ?>>ASF</option>
                                            <option value="Multiply" <?= $tc['deliveryType'] == "Multiply" ? "selected" : null; ?>>Multiply</option>
                                            <option value="Mixed" <?= $tc['deliveryType'] == "Mixed" ? "selected" : null; ?>>Mixed</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center">
                                        <strong>Source of Funding:</strong>
                                        <small><em> To select multiple, hold down Control (Ctrl) and click options</em></small>
                                    </div>
                                    <div class="col-4">
                                        <select class="form-control sofSelect" name="sof[]" multiple>
                                            <?php
                                                $funders = $scdb->get_results("SELECT * FROM funders ORDER BY ID ASC");
                                                foreach ($funders as $funder) 
                                                {
                                                    $selected = in_array((string)$funder->ID, $funtype) ? "selected" : "";
                                            ?>
                                                    <option value="<?= $funder->ID; ?>" <?= $selected; ?>><?= $funder->sofName; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>E-Portfolio:</strong></div>
                                    <div class="col-4">
                                        <select class="form-control" name="eportfolio">
                                            <option value="" selected>None</option>
                                            <?php
                                                $epsCourses = $scdb->get_results("SELECT * FROM eps_courses WHERE active = 1;");
                                                foreach ($epsCourses as $course)
                                                {
                                                    $selected = $course->ID == $tc['eportfolio'] ? "selected" : "";
                                            ?>
                                                    <option value="<?= $course->ID; ?>" <?= $selected; ?>><?= $course->courseName; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>IA English Minimum Level:</strong></div>
                                    <div class="col-4">
                                        <select class="form-control" id="englishLevel" name="englishLevel">
                                            <option value="" selected>--- please select ---</option>
                                            <?php
                                                foreach ($englishLevels as $level) 
                                                {
                                                    $selected = $level->ID == $tc['englishLevel'] ? "selected" : "";
                                            ?>
                                                    <option value="<?= htmlspecialchars($level->ID); ?>" <?= $selected; ?>><?= htmlspecialchars($level->level); ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>IA Maths Minimum Level:</strong></div>
                                    <div class="col-4">
                                        <select class="form-control" name="mathsLevel">
                                            <option value="" selected>--- please select ---</option>
                                            <?php
                                                foreach ($mathsLevels as $level) 
                                                {
                                                    $selected = $level->ID == $tc['mathsLevel'] ? "selected" : "";
                                            ?>
                                                    <option value="<?= htmlspecialchars($level->ID); ?>" <?= $selected; ?>><?= htmlspecialchars($level->level); ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>IA IT Minimum Level:</strong></div>
                                    <div class="col-4">
                                        <select class="form-control" name="itLevel">
                                            <option value="" selected>--- please select ---</option>
                                            <?php
                                                foreach ($itLevels as $level) 
                                                {
                                                    $selected = $level->ID == $tc['itLevel'] ? "selected" : "";
                                            ?>
                                                    <option value="<?= htmlspecialchars($level->ID); ?>" <?= $selected; ?>><?= htmlspecialchars($level->level); ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Update Course:</strong></div>
                                    <div class="col-4">
                                        <button type="submit" name="updateCourse" value="updateCourse" class="btn btn-block btn-success">Update Course</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="card <?= $tc['eportfolio'] != 0 ? "hidden" : null; ?>">
                            <div class="card-body">
                                <h4 class="card-title section_title">Add Learning Aim</h4>
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Select Aim:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" id="newAim">
                                            <option value="" selected>--- please select ---</option>
                                            <?php 
                                                $aims = $scdb->get_results("SELECT *
                                                    FROM our_aims oa
                                                    WHERE NOT EXISTS (
                                                        SELECT 1
                                                        FROM course_aims ca
                                                        WHERE ca.courseID = '" . $tcid . "'
                                                        AND ca.aimID = oa.ID
                                                    )
                                                    ORDER BY aimName ASC
                                                ;");

                                                foreach ($aims as $aim) 
                                                {
                                            ?>
                                                    <option value="<?= $aim->ID; ?>"><?= $aim->aimRef . " - " . $aim->aimName; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Add Aim:</strong></div>
                                    <div class="col-8">
                                        <button type="button" id="addAim" class="btn btn-success btn-block">Add Aim</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                        <div class="card <?= $tc['eportfolio'] != 0 ? "hidden" : null; ?>">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Aims</h4>
                                <hr class="mt-2 mb-0">
                                <div id="courseAims">
                                    <?php
                                        $courseAims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $tcid . "';");
                                        foreach ($courseAims as $aim) 
                                        {
                                            $aimDetails = $scdb->get_row("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "';");
                                    ?>
                                            <div class="row py-2">
                                                <div class="col-8 d-flex align-items-center"><strong><?= $aimDetails->aimRef . " - " . $aimDetails->aimName; ?></strong></div>
                                                <div class="col-4">
                                                    <input type="hidden" name="courseAims[]" value="<?= $aim->aimID; ?>">
                                                    <button type="button" class="btn btn-danger btn-block removeAim">Remove</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    ?>
                                    <div class="row py-2 <?= is_array($courseAims) ? "hidden" : null; ?>" id="noAims">
                                        <div class="col-12 d-flex justify-content-center"><strong>This course has no learning aims.</strong></div>
                                    </div>
                                    <hr class="my-0 <?= is_array($courseAims) ? "hidden" : null; ?>">
                                </div>
                            </div>
                        </div>

                        <script>
                            $("#addAim").on("click", function ()
                            {
                                $("#noAims").next().addClass("hidden");
                                $("#noAims").addClass("hidden");

                                let newAim = $("#newAim").val();
                                let newAimName = $("#newAim option:selected").text();

                                $("#newAim option:selected").remove();

                                $("#courseAims").append(`
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>${newAimName}</strong></div>
                                        <div class="col-4">
                                            <input type="hidden" name="courseAims[]" value="${newAim}">
                                            <button type="button" class="btn btn-danger btn-block removeAim">Remove</button>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                `);
                            });

                            $(document).on("click", ".removeAim", function ()
                            {
                                if ($("#courseAims").children().length <= 4)
                                {
                                    $("#noAims").next().removeClass("hidden");
                                    $("#noAims").removeClass("hidden");
                                }

                                let newAim = $(this).prev().val();
                                let newAimName = $(this).parent().prev().find("strong").text();

                                $("#newAim").append(`
                                    <option value="${newAim}">${newAimName}</option>
                                `);

                                $(this).parent().parent().next().remove();
                                $(this).parent().parent().remove();
                            });
                        </script>

                        <div class="card <?= $tc['eportfolio'] == 0 ? "hidden" : null; ?>">
                            <div class="card-body">
                                <h4 class="card-title section_title">Eportfolio Aims</h4>
                                <hr class="mt-2 mb-0">
                                <?php
                                    $epsCourseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $tc['eportfolio'] . "';");
                                    $aimCount = 0;
                                    foreach ($epsCourseModules as $courseModule) 
                                    {
                                        $moduleDetails = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $courseModule->moduleID . "';");
                                        if ($moduleDetails->aimID == 0) continue;

                                        $aimName = $scdb->get_var("SELECT CONCAT(aimRef, ' - ', aimName) AS aimName FROM our_aims WHERE ID = '" . $moduleDetails->aimID . "';");
                                        $aimCount += 1;
                                ?>
                                        <div class="row py-2">
                                            <div class="col-12 d-flex align-items-center"><strong><?= $aimName; ?></strong></div>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                                <div class="row py-2 <?= $aimCount >= 1 ? "hidden" : null; ?>" id="noAims">
                                    <div class="col-12 d-flex justify-content-center"><strong>This course has no learning aims.</strong></div>
                                </div>
                                <hr class="my-0 <?= $aimCount >= 1 ? "hidden" : null; ?>">
                            </div>
                        </div>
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
    <script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>