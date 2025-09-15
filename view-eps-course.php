<?php
include 'load.php';
include 'inc/simple-table.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$cc = getEPSCourse($ccid);

$courseName = $cc['courseName'];

$criteria = $scdb->get_var("SELECT COUNT(ID) FROM eps_course_criteria WHERE courseID = '" . $ccid . "';");
$resources = $scdb->get_var("SELECT COUNT(ID) FROM eps_course_resources WHERE courseID = '" . $ccid . "' AND active = 1;");
$links = $scdb->get_var("SELECT COUNT(ID) FROM eps_course_links WHERE courseID = '" . $ccid . "';");
$forms = $scdb->get_var("SELECT COUNT(ID) FROM eps_course_reviews WHERE courseID = '" . $ccid . "';");
$notifications = $scdb->get_var("SELECT COUNT(ID) FROM eps_course_notifications WHERE courseID = '" . $ccid . "' AND active = '1';");
$access = unserialize($cc['accessTo']);
$accessCount = $access ? count($access) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createCohort']) {
    $cohortName = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $capacity = isset($_POST['capacity']) ? addslashes($_POST['capacity']) : 0;
    $inserted = $scdb->insert(
        "eps_course_cohorts",
        [
            "name" => $cohortName,
            "courseID" => $ccid,
            "capacity" => $capacity
        ]
    );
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
            <p class="loader__label">View Course</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $courseName);
                close_breadcrumbs();
                ?>

                <div class="row mt-4 flex-wrap">
                    <div class="col-4">
                        <?php
                        if ($aul != 22) {
                        ?>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title section_title">Course Setup</h5>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8"><strong>Course Details</strong></div>
                                        <div class="col-4 text-right">
                                            <a href="edit-eps-course.php?ccid=<?= $ccid; ?>" title="Edit Course"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                            <a href="del-eps-course.php?ccid=<?= $ccid; ?>" title="Delete Course"><i class="fas fa-trash-alt ml-2 fa-lg" style="color:red"></i></a>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8"><strong>Course Criteria (<?= $criteria; ?> Criteri<?= $criteria != 1 ? "a"  : "on"; ?>)</strong></div>
                                        <div class="col-4 text-right">
                                            <a href="eps-course-criteria.php?ccid=<?= $ccid; ?>"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8"><strong>Course Forms (<?= $forms; ?> Form<?= $forms != 1 ? "s"  : ""; ?>)</strong></div>
                                        <div class="col-4 text-right">
                                            <a href="eps-course-reviews.php?ccid=<?= $ccid; ?>"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8"><strong>Course Resources (<?= $resources; ?> File<?= $resources != 1 ? "s"  : ""; ?>)</strong></div>
                                        <div class="col-4 text-right">
                                            <a href="edit-eps-course-resources.php?ccid=<?= $ccid; ?>" title="Edit Resources"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8"><strong>Course Links (<?= $links; ?> Link<?= $links != 1 ? "s"  : ""; ?>)</strong></div>
                                        <div class="col-4 text-right">
                                            <a href="edit-eps-course-links.php?ccid=<?= $ccid; ?>" title="Edit Links"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-8"><strong>Course Notifications (<?= $notifications; ?> Notification<?= $notifications != 1 ? "s"  : ""; ?>)</strong></div>
                                        <div class="col-4 text-right">
                                            <a href="edit-eps-course-notifications.php?ccid=<?= $ccid; ?>" title="Edit Notifications"><i class="fas fa-pencil-alt fa-lg" style="color:green"></i></a>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <?php
                                    if ($aul != 19 && $aul != 22) {
                                    ?>
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Find Learners</strong></div>
                                            <div class="col-4 text-right">
                                                <a href="add-learners-to-eps-course.php?cid=<?= $ccid; ?>" title="Find Learners"><i class="fas fa-search fa-lg"></i></a>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                        <?php
                        if ($aul != 19 && $aul != 22) {
                        ?>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title section_title">Create New Cohort</h5>
                                    <form method="POST">
                                        <hr class="mt-2 mb-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Name:</strong></div>
                                            <div class="col-8">
                                                <input type="text" name="name" class="form-control" placeholder="Name..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Capacity:</strong></div>
                                            <div class="col-8">
                                                <input type="number" name="capacity" class="form-control" placeholder="Capacity..." min="1" , max="1000" required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Create:</strong></div>
                                            <div class="col-8">
                                                <button type="submit" class="btn btn-block btn-success" name="createCohort" value="createCohort">Create Cohort</button>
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
                    <div class="col-8">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#activeCohorts" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Active Cohorts</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#archivedCohorts" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Archived Cohorts</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#modules" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Modules</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#criteria" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Criteria</span></a></li>
                        </ul>

                        <div class="tab-content mt-2">
                            <div class="tab-pane active" id="activeCohorts" role="tabpanel">
                                <?php
                                $table = new simpleTable("courseActiveCohorts");

                                $table->setHeaders(["Name", "KSB Trainer", "Capacity", "Tools"]);

                                if ($aul == 22) {
                                    $table->setQuery("SELECT DISTINCT ch.ID, ch.courseID
                                            FROM leads l
                                            LEFT JOIN learner_eps_courses lec ON lec.learnerID = l.ID
                                            LEFT JOIN eps_course_cohorts ch ON ch.ID = lec.cohortID
                                            WHERE ch.active = 1
                                            AND ch.courseID = '" . $ccid . "'
                                            AND l.employerID = '" . $employerID . "'
                                        ;");
                                } else {
                                    $table->setQuery("SELECT ID, courseID FROM eps_course_cohorts WHERE courseID = '" . $ccid . "' AND active = '1';");
                                }

                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSort(0, "ASC");
                                $table->setEmptyText("There are no cohorts that match your criteria");
                                $table->setLengthControlText("Cohort");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);

                                $table->setMappings(function ($record) use ($scdb) {
                                    $cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $record->ID . "';");
                                    $tutorName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS tutorName FROM admin_users WHERE userID = '" . $cohort->staffID . "';");
                                    $tutorName = $tutorName ?? "No KSB Trainer";

                                    $learnerCount = $scdb->get_var("SELECT COUNT(*)
                                            FROM learner_eps_courses
                                            WHERE cohortID = '" . $cohort->ID . "'
                                        ;");

                                    $title = "<a href='view-eps-cohort.php?id=" . $cohort->ID . "'><strong>" . $cohort->name . "</strong></a>";

                                    $percent = ceil(($learnerCount / $cohort->capacity) * 100);
                                    $capacity = "
                                            <div class='taskBar' title='" . ($cohort->capacity - $learnerCount) . " spaces remaining.'>
                                                <div class='taskPercent' style='width: " . $percent . "%;' title='" .  $learnerCount . " spaces filled.'></div>
                                            </div>
                                        ";

                                    $tools = "
                                            <a href='duplicate-eps-cohort.php?id=" . $cohort->ID . "&ccid=" . $record->courseID . "'><i class='fas fa-copy fa-lg'></i></a> |
                                            <a href='delete-eps-cohort.php?cohortID=" . $cohort->ID . "&courseID=" . $record->courseID . "' title='Delete Cohort'><i class='fas fa-trash-alt fa-lg' style='color:red;'></i></a>
                                        ";

                                    return [
                                        [$title, $tutorName, $capacity, $tools],
                                        [$cohort->name, $tutorName, $percent, 1]
                                    ];
                                });

                                $table->buildTable();
                                ?>
                            </div>

                            <div class="tab-pane" id="archivedCohorts" role="tabpanel">
                                <?php
                                $table = new simpleTable("courseArchivedCohorts");

                                $table->setHeaders(["Name", "KSB Trainer", "Capacity"]);

                                if ($aul == 22) {
                                    $table->setQuery("SELECT DISTINCT ch.ID 
                                            FROM leads l
                                            LEFT JOIN learner_eps_courses lec ON lec.learnerID = l.ID
                                            LEFT JOIN eps_course_cohorts ch ON ch.ID = lec.cohortID
                                            WHERE ch.active = 0
                                            AND ch.courseID = '" . $ccid . "'
                                            AND l.employerID = '" . $employerID . "'
                                        ;");
                                } else {
                                    $table->setQuery("SELECT ID FROM eps_course_cohorts WHERE courseID = '" . $ccid . "' AND active = '0';");
                                }

                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSort(0, "ASC");
                                $table->setEmptyText("There are no cohorts that match your criteria");
                                $table->setLengthControlText("Cohort");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);

                                $table->setMappings(function ($record) use ($scdb) {
                                    $cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $record->ID . "';");
                                    $tutorName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS tutorName FROM admin_users WHERE userID = '" . $cohort->staffID . "';");
                                    $tutorName = $tutorName ?? "No KSB Trainer";

                                    $learnerCount = $scdb->get_var("SELECT COUNT(*)
                                            FROM learner_eps_courses
                                            WHERE cohortID = '" . $cohort->ID . "'
                                        ;");

                                    $title = "<a href='view-eps-cohort.php?id=" . $cohort->ID . "'><strong>" . $cohort->name . "</strong></a>";

                                    $percent = ceil(($learnerCount / $cohort->capacity) * 100);
                                    $capacity = "
                                            <div class='taskBar' title='" . ($cohort->capacity - $learnerCount) . " spaces remaining.'>
                                                <div class='taskPercent' style='width: " . $percent . "%;' title='" .  $learnerCount . " spaces filled.'></div>
                                            </div>
                                        ";

                                    return [
                                        [$title, $tutorName, $capacity],
                                        [$cohort->name, $tutorName, $percent]
                                    ];
                                });

                                $table->buildTable();
                                ?>
                            </div>

                            <div class="tab-pane" id="modules" role="tabpanel">
                                <?php
                                $table = new simpleTable("courseModules");

                                $table->setHeaders(["Name", "Description", "Order", "Display Rule"]);
                                $table->setQuery("SELECT m.moduleName, m.moduleDescription, cm.* FROM eps_course_modules cm LEFT JOIN eps_modules m ON cm.moduleID = m.ID WHERE cm.courseID = '" . $ccid . "';");

                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSort(2, "ASC");
                                $table->setEmptyText("There are no modules that match your criteria");
                                $table->setLengthControlText("Module");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);

                                $table->setMappings(function ($record) use ($scdb) {
                                    switch ($record->revealType) {
                                        case '1':
                                            $displayRule = "Start of Course.";
                                            break;
                                        case '2':
                                            $displayRule = $record->revealDelay . " days after start of course.";
                                            break;
                                        case '3':
                                            $prerequisite = $scdb->get_var("SELECT moduleName FROM eps_modules WHERE ID = '" . $record->revealModule . "';");
                                            $displayRule = "After completing: " . $prerequisite . ".";
                                            break;
                                    }

                                    $title = "<a href='view-eps-module.php?caid=" . $record->moduleID . "'><strong>" . $record->moduleName . "</strong></a>";
                                    $description = $record->moduleDescription != "" ? $record->moduleDescription : "No Description";

                                    return [
                                        [$title, $description, $record->courseOrder + 1, $displayRule],
                                        [$record->moduleName, $description, $record->courseOrder + 1, $displayRule]
                                    ];
                                });

                                $table->buildTable();
                                ?>
                            </div>

                            <div class="tab-pane" id="criteria" role="tabpanel">
                                <?php
                                $table = new simpleTable("courseCriteria");

                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSort(2, "ASC");
                                $table->setEmptyText("There is no criteria that match your criteria");
                                $table->setLengthControlText("Criteria");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);

                                if ($cc['useModuleCriteria'] == 1) {
                                    $table->setHeaders(["Name", "Unit", "Type", "Demonstrations"]);
                                    $table->setQuery("SELECT mc.title, m.moduleName, mc.type, mc.demonstrations FROM eps_course_modules cm LEFT JOIN eps_modules m ON cm.moduleID = m.ID LEFT JOIN eps_module_criteria mc ON m.ID = mc.moduleID WHERE cm.courseID = '" . $ccid . "' AND mc.active = 1;");

                                    $table->setMappings(function ($record) use ($scdb) {
                                        switch ($record->type) {
                                            case '1':
                                                $type = "Knowledge";
                                                break;
                                            case '2':
                                                $type = "Skill";
                                                break;
                                            case '3':
                                                $type = "Behaviour";
                                                break;
                                            default:
                                                $type = "None";
                                                break;
                                        }
                                        return [
                                            [$record->title, $record->moduleName, $type, $record->demonstrations],
                                            [$record->title, $record->moduleName, $type, $record->demonstrations]
                                        ];
                                    });
                                } else {
                                    $table->setHeaders(["Name", "Type", "Demonstrations"]);
                                    $table->setQuery("SELECT title, demonstrations, `type` FROM eps_course_criteria WHERE courseID = '" . $ccid . "' AND active = 1;");

                                    $table->setMappings(function ($record) use ($scdb) {
                                        switch ($record->type) {
                                            case '1':
                                                $type = "Knowledge";
                                                break;
                                            case '2':
                                                $type = "Skill";
                                                break;
                                            case '3':
                                                $type = "Behaviour";
                                                break;
                                            default:
                                                $type = "None";
                                                break;
                                        }
                                        return [
                                            [$record->title, $type, $record->demonstrations]
                                        ];
                                    });
                                }

                                $table->buildTable();
                                ?>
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
        $(function() {
            // For select 2
            $(".select2").select2();
            $('.dropify').dropify();

        });
    </script>
    <script>
        $(function() {
            $('#active_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],

                "displayLength": 25,
                "scrollY": '400px',
                "autoWidth": false
            });
        });
        $(function() {
            $('#completed_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "scrollY": '400px',
                "autoWidth": false
            });
        });
    </script>
</body>

</html>