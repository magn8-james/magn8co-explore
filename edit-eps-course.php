<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$courseID = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_course'] == 'add_course') {
    $course_name = isset($_POST['course_name']) ? addslashes($_POST['course_name']) : "";
    $courseType = isset($_POST['courseType']) ? addslashes($_POST['courseType']) : "";
    $course_description = isset($_POST['course_description']) ? addslashes($_POST['course_description']) : "";
    $course_length = isset($_POST['course_length']) ? addslashes($_POST['course_length']) : "";
    $otjHours = isset($_POST['otjHours']) ? addslashes($_POST['otjHours']) : "";
    $useModuleCriteria = isset($_POST['useModuleCriteria']) ? addslashes($_POST['useModuleCriteria']) : "";

    if ($courseID == 0) {
        $inserted = $scdb->insert(
            "eps_courses",
            [
                "courseName" => $course_name,
                "courseType" => $courseType,
                "courseDescription" => $course_description,
                "courseLength" => $course_length,
                "otjHours" => $otjHours,
                "useModuleCriteria" => $useModuleCriteria
            ]
        );

        if ($inserted) {
            $courseID = $scdb->getInsert_Id();
            header('Location: view-eps-course.php?ccid=' . $courseID);
            exit;
        }
    } else {
        $updated = $scdb->query(
            "UPDATE eps_courses SET 
            courseName = '" . $course_name . "', 
            courseType = '" . $courseType . "',
            courseDescription = '" . $course_description . "',
            courseLength = '" . $course_length . "',
            otjHours = '" . $otjHours . "',
            useModuleCriteria = '" . $useModuleCriteria . "'
            WHERE ID = '" . $courseID . "'"
        );

        $courseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $courseID . "' ORDER BY courseOrder ASC;");

        $modules = isset($_POST['moduleID']) ? $_POST['moduleID'] : [];
        $scheduleType = isset($_POST['scheduleType']) ? $_POST['scheduleType'] : [];
        $scheduleTime = isset($_POST['scheduleTime']) ? $_POST['scheduleTime'] : [];
        $scheduleModule = isset($_POST['scheduleModule']) ? $_POST['scheduleModule'] : [];
        $mandatory = isset($_POST['mandatory']) ? $_POST['mandatory'] : [];

        foreach ($modules as $key => $module) {
            $updated = $scdb->query(
                "UPDATE eps_course_modules SET 
                revealType = '" . $scheduleType[$key] . "', 
                revealDelay = '" . $scheduleTime[$key] . "', 
                revealModule = '" . $scheduleModule[$key] . "',
                mandatoryType = '" . $mandatory[$key] . "',
                courseOrder = '" . $key . "' 
                WHERE ID = '" . $module . "';"
            );
        }

        foreach ($courseModules as $key => $module) {
            if (!in_array($module->ID, $modules)) {
                $deleted = $scdb->query("DELETE FROM course_modules WHERE ID = '" . $module->ID . "';");
            }
        }
    }

    header('Location: view-eps-course.php?ccid=' . $courseID);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_module'] == 'add_module') {
    $inserted = $scdb->insert('eps_course_modules', ['courseID' => $courseID, 'moduleID' => $_POST['module']]);
    $notification = "Module added to course, add another below or click on the continue button.";
    $cohorts = $scdb->get_results("SELECT ID FROM eps_course_cohorts WHERE courseID = '" . $courseID . "' AND active = 1", ARRAY_A);
}

$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $courseID . "';");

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
            <p class="loader__label">Build a Course</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Course");
                close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <form class="form-horizontal" method="post">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Course Details</h4>
                                    <hr class="mt-2 mb-0">
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>Course Name:</strong></div>
                                        <div class="col-4">
                                            <input type="text" name="course_name" class="form-control" value="<?= $course->courseName; ?>" placeholder="Course Name...">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <!-- <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Course Type:</strong></div>
                                    <div class="col-4">
                                        <select name="courseType" class="form-control" required>
                                            <option value="">--- Please Select ---</option>
                                            <option value="1" <?= $course->courseType == 1 ? "selected" : null; ?>>Course</option>
                                            <option value="2" <?= $course->courseType == 2 ? "selected" : null; ?>>NVQ</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0"> -->
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>Course Length (Days):</strong></div>
                                        <div class="col-4">
                                            <input type="number" class="form-control" name="course_length" placeholder="0" value="<?= $course->courseLength; ?>">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>Minimum OTJ:</strong></div>
                                        <div class="col-4">
                                            <input type="number" class="form-control" name="otjHours" placeholder="0" value="<?= $course->otjHours; ?>">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>Description:</strong></div>
                                        <div class="col-4">
                                            <textarea name="course_description" class="form-control" rows="4" placeholder="Course Description..."><?= $course->courseDescription; ?></textarea>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>Use Module Criteria:</strong></div>
                                        <div class="col-4 d-flex justify-content-end">
                                            <label class="switch mb-0">
                                                <input type="checkbox" class="criteriaSelector" name="useModuleCriteria" value="1" <?= $course->useModuleCriteria == 1 ? "checked" : null; ?>>
                                                <span class="slider" style="width:40px;"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong>Update Course:</strong></div>
                                        <div class="col-4 d-flex justify-content-end">
                                            <button type="submit" name="add_course" value="add_course" class="btn btn-success btn-block">Update Course</button>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
                            </div>
                            <?php
                            if ($courseID) {
                            ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Course Modules</h4>
                                        <hr class="mt-2 mb-0">
                                        <div id="modules">
                                            <?php
                                            $previousModules = [];
                                            $courseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $courseID . "' ORDER BY courseOrder ASC;");
                                            foreach ($courseModules as $key => $courseModule) {
                                                $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $courseModule->moduleID . "';");
                                            ?>
                                                <div style="background-color: #FFFFFF;">
                                                    <div class="row py-2">
                                                        <div class="col-10 d-flex align-items-center">
                                                            <h5 class="mb-0"><strong><?= $module->moduleName; ?></strong> | <?= $module->length != 0 ? $module->length . " Days" : "No Deadline"; ?></h5>
                                                        </div>
                                                        <div class="col-2 row">
                                                            <div class="col-9">
                                                                <input type="hidden" name="moduleID[]" class="form-control" value="<?= $courseModule->ID; ?>">
                                                                <a href="remove-module-from-eps-course.php?id=<?= $courseModule->ID; ?>&ccid=<?= $courseID; ?>">
                                                                    <button type="button" class="btn btn-block btn-danger">Remove</button>
                                                                </a>
                                                            </div>
                                                            <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                                <i class="fas fa-lg fa-grip-lines"></i>
                                                            </div>
                                                        </div>
                                                        <div class="col-4 my-2">
                                                            <select name="mandatory[]" class="form-control" required>
                                                                <option value="1" <?= $courseModule->mandatoryType == "1" ? "selected" : null; ?>>Mandatory Unit</option>
                                                                <option value="2" <?= $courseModule->mandatoryType == "2" ? "selected" : null; ?>>Optional Unit</option>
                                                                <option value="3" <?= $courseModule->mandatoryType == "3" ? "selected" : null; ?>>Additional Unit</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-4 my-2">
                                                            <select name="scheduleType[]" class="form-control" id="type_<?= $key + 1; ?>" required>
                                                                <option value="" selected>--- Please Select ---</option>
                                                                <option value="1" <?= $courseModule->revealType == "1" ? "selected" : null; ?>>Reveal On Start</option>
                                                                <option value="2" <?= $courseModule->revealType == "2" ? "selected" : null; ?>>Reveal After Delay:</option>
                                                                <option value="3" <?= $courseModule->revealType == "3" ? "selected" : null; ?>>Reveal On Completion:</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-4 my-2 <?= $courseModule->revealType != "2" && $courseModule->revealType != "3" ? null : "hidden"; ?>" id="start_<?= $key + 1; ?>"></div>
                                                        <div class="col-4 my-2 <?= $courseModule->revealType == "2" ? null : "hidden"; ?>" id="delay_<?= $key + 1; ?>">
                                                            <input type="number" name="scheduleTime[]" class="form-control" value="<?= $courseModule->revealDelay; ?>">
                                                        </div>
                                                        <div class="col-4 my-2 <?= $courseModule->revealType == "3" ? null : "hidden"; ?>" id="module_<?= $key + 1; ?>">
                                                            <select name="scheduleModule[]" class="form-control">
                                                                <option value="" selected>--- Please Select ---</option>
                                                                <?php
                                                                foreach ($previousModules as $previous) {
                                                                    $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $previous->moduleID . "';");
                                                                ?>
                                                                    <option value="<?= $previous->moduleID; ?>" <?= $courseModule->revealModule == $previous->moduleID ? "selected" : null; ?>><?= $module->moduleName; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="py-1 pl-1" style="background-color: #EEEEEE; border-left: 2px solid #CCCCCC;"><?= $module->moduleDescription; ?></div>
                                                        </div>
                                                    </div>
                                                    <hr class="my-0">
                                                </div>
                                                <script>
                                                    $("#type_<?= $key + 1; ?>").change(function() {
                                                        $("#start_<?= $key + 1; ?>").addClass("hidden");
                                                        $("#delay_<?= $key + 1; ?>").addClass("hidden");
                                                        $("#module_<?= $key + 1; ?>").addClass("hidden");
                                                        if ($(this).val() == "1") {
                                                            $("#start_<?= $key + 1; ?>").removeClass("hidden");
                                                        } else if ($(this).val() == "2") {
                                                            $("#delay_<?= $key + 1; ?>").removeClass("hidden");
                                                        } else if ($(this).val() == "3") {
                                                            $("#module_<?= $key + 1; ?>").removeClass("hidden");
                                                        }
                                                    });
                                                </script>
                                            <?php
                                                array_push($previousModules, $courseModule);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </form>
                    </div>
                    <div class="col-4">
                        <?php
                        if ($courseID) {
                        ?>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Add a Module</h4>
                                    <hr class="mt-2 mb-0">
                                    <?php
                                    if ($notification) {
                                    ?>
                                        <div class="more_bg">
                                            <?= $notification; ?>
                                        </div>
                                        <hr class="my-0">
                                    <?php
                                    }
                                    ?>
                                    <form method="post">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Choose Module:</strong></div>
                                            <div class="col-8">
                                                <select class="form-control" name="module" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    $modules = $scdb->get_results("SELECT * FROM eps_modules ORDER BY moduleName ASC");
                                                    foreach ($modules as $module) {
                                                    ?>
                                                        <option value="<?= $module->ID; ?>"><?= $module->moduleName; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Add Unit:</strong></div>
                                            <div class="col-8">
                                                <button type="submit" name="add_module" value="add_module" class="btn btn-success btn-block">Add Unit</button>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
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