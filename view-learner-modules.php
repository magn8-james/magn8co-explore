<?php
include 'load.php';
include 'inc/simple-table.php';
error_reporting(E_ALL);
// ini_set("display_errors", 1);
date_default_timezone_set('UTC');

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$lcid = isset($_GET['lcid']) ? $_GET['lcid'] : 0;

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $lcid . "';");
$mandatoryModules = $scdb->get_results("SELECT lm.ID, lm.active, lm.moduleID FROM learner_modules lm LEFT JOIN eps_course_modules cm ON lm.courseID = cm.courseID AND lm.moduleID = cm.moduleID WHERE lm.learnerCourseID = '" . $lcid . "' AND cm.mandatoryType = 1;");
$optionalModules = $scdb->get_results("SELECT lm.ID, lm.active, lm.moduleID FROM learner_modules lm LEFT JOIN eps_course_modules cm ON lm.courseID = cm.courseID AND lm.moduleID = cm.moduleID WHERE lm.learnerCourseID = '" . $lcid . "' AND cm.mandatoryType = 2;");
$additionalModules = $scdb->get_results("SELECT lm.ID, lm.active, lm.moduleID FROM learner_modules lm LEFT JOIN eps_course_modules cm ON lm.courseID = cm.courseID AND lm.moduleID = cm.moduleID WHERE lm.learnerCourseID = '" . $lcid . "' AND cm.mandatoryType = 3;");
$learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCohort']) 
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $capacity = isset($_POST['capacity']) ? addslashes($_POST['capacity']) : 0;
    $staffID = isset($_POST['staffID']) ? addslashes($_POST['staffID']) : 0;
    $updated = $scdb->query("UPDATE eps_course_cohorts SET name = '" . $name . "', capacity = '" . $capacity . "', staffID = '" . $staffID . "' WHERE ID = '" . $id . "';");
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="dist/css/simple-table.css" rel="stylesheet" type="text/css" />
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Learner Modules</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $learnerName);
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="section_title">Learner Modules</h4>
                                <hr class="mt-2 mb-0">
                                <h5 class="mt-2 moduleHeader d-flex justify-content-between">
                                    <strong>Mandatory</strong>
                                    <i class="fas fa-lg fa-caret-left"></i>
                                </h5>
                                <hr class="mt-2 mb-0">
                                <div class="moduleOptions hidden">
                                    <?php
                                        foreach ($mandatoryModules as $key => $learnerModule) 
                                        {
                                            $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $learnerModule->moduleID . "';");
                                    ?>
                                            <div class="d-flex py-1">
                                                <div class="col-1 d-flex align-items-center">
                                                    <label class="switch mb-0">
                                                        <input type="checkbox" class="moduleSelector" value="<?= $learnerModule->ID; ?>" checked disabled>
                                                        <span class="slider" style="width: 40px;"></span>
                                                    </label>
                                                </div>
                                                <div class="col-11"><strong><?= $module->moduleName; ?></strong></div>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }

                                        if (!is_array($mandatoryModules))
                                        {
                                    ?>
                                            <div class="d-flex py-2">
                                                There are no mandatory units for this course.
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    ?>
                                </div>

                                <h5 class="mt-2 moduleHeader d-flex justify-content-between">
                                    <strong>Optional</strong>
                                    <i class="fas fa-lg fa-caret-left"></i>
                                </h5>
                                <hr class="mt-2 mb-0">
                                <div class="moduleOptions hidden">
                                    <?php
                                        foreach ($optionalModules as $key => $learnerModule) 
                                        {
                                            $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $learnerModule->moduleID . "';");
                                    ?>
                                            <div class="d-flex py-1">
                                                <div class="col-1 d-flex align-items-center">
                                                    <label class="switch mb-0">
                                                        <input type="checkbox" class="moduleSelector" value="<?= $learnerModule->ID; ?>" <?= $learnerModule->active == 1 ? "checked" : null; ?>>
                                                        <span class="slider" style="width: 40px;"></span>
                                                    </label>
                                                </div>
                                                <div class="col-11"><strong><?= $module->moduleName; ?></strong></div>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }

                                        if (!is_array($optionalModules))
                                        {
                                    ?>
                                            <div class="d-flex py-2">
                                                There are no optional units for this course.
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    ?>
                                </div>

                                <h5 class="mt-2 moduleHeader d-flex justify-content-between">
                                    <strong>Additional</strong>
                                    <i class="fas fa-lg fa-caret-left"></i>
                                </h5>
                                <hr class="mt-2 mb-0">
                                <div class="moduleOptions hidden">
                                    <?php
                                        foreach ($additionalModules as $key => $learnerModule) 
                                        {
                                            $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $learnerModule->moduleID . "';");
                                    ?>
                                            <div class="d-flex py-1">
                                                <div class="col-1 d-flex align-items-center">
                                                    <label class="switch mb-0">
                                                        <input type="checkbox" class="moduleSelector" value="<?= $learnerModule->ID; ?>" <?= $learnerModule->active == 1 ? "checked" : null; ?>>
                                                        <span class="slider" style="width: 40px;"></span>
                                                    </label>
                                                </div>
                                                <div class="col-11"><strong><?= $module->moduleName; ?></strong></div>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }

                                        if (!is_array($additionalModules))
                                        {
                                    ?>
                                            <div class="d-flex py-2">
                                                There are no additional units for this course.
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        
                    </div>
                </div>                
            </div>
        </div>

        <style>
            .d-flex:has(.col-1 .switch input[type='checkbox']:checked) 
            {
                background-color: #EEEEEE;
            }

            .moduleHeader:hover
            {
                cursor: pointer;
            }

            .moduleOptions
            {
                padding-left: 5px;
                border-left: 2px solid #CCCCCC;
                background-color: #EEEEEE;
            }
        </style>

        <script>
            $(document).on("click", ".moduleHeader", function ()
            {
                $(this).next().next().toggleClass("hidden");
                $(this).find(".fas").toggleClass("fa-caret-left");
                $(this).find(".fas").toggleClass("fa-caret-down");
            });

            $(document).on("change", ".moduleSelector", function ()
            {
                console.log("runs");
                let learnerModuleID = $(this).val();
                $.ajax(
                {
                    type: 'POST',
                    url: 'toggle-learner-module.php',
                    data: 
                    {
                        learnerModuleID: learnerModuleID
                    },
                    success: function(data) 
                    {
                        console.log("runs2");
                    }
                });
            });
        </script>

        <footer class="footer mt-5">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>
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
</body>
</html>