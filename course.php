<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_commercial_courses WHERE ID = '" . $_GET['cid'] . "';");
$course = $scdb->get_row("SELECT * FROM commercial_courses WHERE ID = '" .  $learnerCourse->courseID . "';");

$timeWidth = floor(((time() - $learnerCourse->start_date) / ($learnerCourse->end_date - $learnerCourse->start_date)) * 100);

$taskCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
$completeCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = 3;");
$submitCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = 2;");
$criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = '1';");
$criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");

$completeWidth = floor(($completeCount / $taskCount) * 100);
$submitWidth = floor(($submitCount / $taskCount) * 100);
$metWidth = floor(($criteriaMetCount / $criteriaTotalCount) * 100);

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="dist/css/pages/float-chart.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link rel="stylesheet" href="dist/css/pages/index.css" />
<script type="text/javascript" src="dist/js/pages/highlight.pack.js"></script>
<script>
    hljs.initHighlightingOnLoad();
</script>
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
<link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
<link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
<link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
<link rel="stylesheet" href="/dist/css/dropify.min.css">
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
        get_topbar();
        get_mobile_topbar();
        // get_leftbar(); 
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">


                <div class="row mt-3">
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    <div>Task Details</div>
                                </h4>
                                <h4><strong><?php echo $course->courseName; ?></strong></h4>
                                <label class="mb-0"><strong>Timeline: </strong></label>
                                <div class="timeBar">
                                    <div class="timePercent" style="width: <?php echo $timeWidth; ?>%;"></div>
                                </div>
                                <div class="timeLabels d-flex justify-content-between">
                                    <div class="timeLabel"><?php echo date("jS F Y", $learnerCourse->start_date); ?></div>
                                    <div class="timeLabel"><?php echo $learnerCourse->start_date == $learnerCourse->end_date ? "No End Date" : date("jS F Y", $learnerCourse->end_date); ?></div>
                                </div>
                                <label class="mb-0 mt-2"><strong>Tasks: </strong></label>
                                <div class="taskBar">
                                    <div class="taskPercent" style="width: <?php echo $completeWidth; ?>%;"></div>
                                    <div class="submitPercent" style="width: <?php echo $submitWidth; ?>%;"></div>
                                </div>
                                <div class="taskLabels d-flex justify-content-end">
                                    <div class="completeLabel ml-2 mt-1">Complete: <?php echo $completeWidth; ?>%</div>
                                    <div class="submittedLabel ml-2 mt-1">Submitted: <?php echo $submitWidth; ?>%</div>
                                </div>
                                <label class="mb-0 mt-2"><strong>Criteria: </strong></label>
                                <div class="taskBar">
                                    <div class="taskPercent" style="width: <?php echo $metWidth; ?>%;"></div>
                                </div>
                                <div class="taskLabels d-flex justify-content-end">
                                    <div class="completeLabel ml-2 mt-1">Met: <?php echo $metWidth; ?>%</div>
                                </div>
                                <label class="mb-0 mt-2"><strong>Notifications: </strong></label>
                                <?php
                                $notifications = $scdb->get_var("SELECT COUNT(ID) FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->ID . "' AND forLearner = 1;");
                                if ($notifications >= 1) {
                                    $notifications = $scdb->get_results("SELECT * FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->ID . "' AND forLearner = 1;");
                                    foreach ($notifications as $notification) {
                                        if ($notification->taskID != 0) {
                                            $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $notification->taskID . "';");
                                            $task = $scdb->get_row("SELECT name FROM commercial_tasks WHERE ID = '" . $learnerTask->taskID . "';")->name;
                                            $taskString = "<strong>" . $task . " | </strong>";
                                        }

                                        $text = "";
                                        switch ($notification->type) {
                                            case "1":
                                                $text = "A tutor sent you a message.";
                                                break;
                                            case "2":
                                                $text = "Submission marked as complete.";
                                                break;
                                            case "3":
                                                $text = "Submission marked partially complete.";
                                                break;
                                            case "4":
                                                $text = "Submission marked as work required.";
                                                break;
                                            case "5":
                                                $text = "Meeting Booked.";
                                                break;
                                            case "6":
                                                $text = "Meeting cancelled.";
                                                break;
                                            case "7":
                                                $text = "Meeting confirmed.";
                                                break;
                                            default:
                                                break;
                                        }

                                        if ($notification->taskID != 0) {
                                ?>
                                            <a href="task.php?tid=<?php echo $learnerTask->ID; ?>&cid=<?php echo $_GET['cid']; ?>&chat=1">
                                            <?php
                                        }
                                            ?>
                                            <div class="notification mt-2">
                                                <?php echo $taskString . $text; ?>
                                            </div>
                                            <?php
                                            if ($notification->taskID != 0) {
                                            ?>
                                            </a>
                                    <?php
                                            }
                                        }
                                    } else {
                                    ?>
                                    <div class="notification mt-2">No Notifications</div>
                                <?php
                                    }
                                ?>
                                <label class="mb-0 mt-2"><strong>Course Modules: </strong></label>
                                <?php
                                $courseModules = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $course->ID . "' ORDER BY courseOrder ASC;");
                                foreach ($courseModules as $key => $courseModule) {
                                    $module = $scdb->get_row("SELECT * FROM commercial_aims WHERE ID = '" . $courseModule->aimID . "';");
                                    $moduleTaskCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "' AND learnerID = '" . $user->learnerID . "';");
                                    $moduleCompleteCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "' AND learnerID = '" . $user->learnerID . "' AND status = 3;");
                                    $moduleSubmitCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "' AND learnerID = '" . $user->learnerID . "' AND status = 2;");

                                    $moduleStatusClass = "";
                                    $moduleStatusString = "";

                                    if ($moduleTaskCount == $moduleCompleteCount) {
                                        $moduleStatusClass = "complete";
                                        $moduleStatusString = "<i class='fas fa-check'></i>";
                                    } else if ($moduleTaskCount == ($moduleCompleteCount + $moduleSubmitCount)) {
                                        $moduleStatusClass = "submitted";
                                        $moduleStatusString = "<i class='fas fa-paper-plane'></i>";
                                    } else {
                                        $moduleStatusString = "<i class='fas fa-clock'></i>";
                                    }
                                ?>
                                    <div class="module mt-2" id="module_<?php echo $key + 1; ?>">
                                        <div class="moduleHeader">
                                            <div class="moduleTitle"><strong>Module <?php echo $key + 1; ?> | </strong><?php echo $module->aimName; ?></div>
                                            <div class="moduleStatus <?php echo $moduleStatusClass; ?>"><?php echo $moduleStatusString; ?></div>
                                        </div>
                                        <div class="moduleBody hidden" id="body_<?php echo $key + 1; ?>">
                                            <hr>
                                            <?php
                                            $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->aimID . "' ORDER BY ID ASC;");
                                            foreach ($moduleTasks as $moduleTask) {
                                                $task = $scdb->get_row("SELECT * FROM commercial_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                                $learnerTask = $scdb->get_row(
                                                    "SELECT * FROM learner_tasks WHERE 
                                                            courseID = '" . $course->ID . "' AND 
                                                            moduleID = '" . $module->ID . "' AND 
                                                            learnerID = '" . $user->learnerID . "' AND 
                                                            taskID = '" . $task->ID . "';"
                                                );
                                                $statusString = "";
                                                $statusClass = "";
                                                switch ($learnerTask->status) {
                                                    case "1":
                                                        $statusString = "<i class='fas fa-clock'></i>";
                                                        break;
                                                    case "2":
                                                        $statusString = "<i class='fas fa-paper-plane'></i>";
                                                        $statusClass = "submitted";
                                                        break;
                                                    case "3":
                                                        $statusString = "<i class='fas fa-check'></i>";
                                                        $statusClass = "complete";
                                                        break;
                                                }
                                            ?>
                                                <div class="taskRow mt-1">
                                                    <div class="taskName"><?php echo $task->name; ?></div>
                                                    <div class="taskStatus <?php echo $statusClass; ?>"><?php echo $statusString; ?></div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <script>
                                        $("#module_<?php echo $key + 1; ?>").click(function() {
                                            $("#body_<?php echo $key + 1; ?>").toggleClass("hidden");
                                        });
                                    </script>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-8">
                        <?php
                        $courseModules = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $course->ID . "' ORDER BY courseOrder ASC;");
                        foreach ($courseModules as $key => $courseModule) {
                            $module = $scdb->get_row("SELECT * FROM commercial_aims WHERE ID = '" . $courseModule->aimID . "';");
                            $learnerModule = $scdb->get_row("SELECT * FROM learner_modules WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "';");
                            $prerequisite = $scdb->get_row("SELECT completed FROM learner_modules WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND moduleID = '" . $learnerModule->prerequisite . "';");
                            if (isset($prerequisite) && $prerequisite->completed == 0) {
                                $checkTasks = $scdb->get_col("SELECT status FROM learner_tasks WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->courseID . "' AND moduleID = '" . $prerequisite->moduleID . "';");
                                if (count($checkTasks) >= 1 && !(in_array(1, $checkTasks) || in_array(2, $checkTasks))) {
                                    $updated = $scdb->query("UPDATE learner_modules SET completed = '" . time() . "';");
                                    $prerequisite->completed = time();
                                }
                            }
                            if ($learnerModule->prerequisite == 0 || ($learnerModule->prerequisite >= 1 && $prerequisite->completed >= 1)) {
                        ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title"><strong>Module <?php echo $key + 1; ?> | </strong> <?php echo $module->aimName; ?></h4>
                                        <h5><strong>Description:</strong></h5>
                                        <p><?php echo $module->aimDescription; ?></p>
                                        <div class="table-responsive mt-40">
                                            <div class="row">
                                                <div class="col-12">
                                                    <table id="taskList_<?php echo $key; ?>" class="table display table-bordered table-striped" style="width: 100%" ;>
                                                        <thead>
                                                            <tr>
                                                                <th>Task Name</th>
                                                                <th>Due</th>
                                                                <th>Status</th>
                                                                <th>View</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->aimID . "' ORDER BY ID ASC;");
                                                            foreach ($moduleTasks as $moduleTask) {
                                                                $task = $scdb->get_row("SELECT * FROM commercial_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                                                $learnerTask = $scdb->get_row(
                                                                    "SELECT * FROM learner_tasks WHERE 
                                                                    courseID = '" . $course->ID . "' AND 
                                                                    moduleID = '" . $module->ID . "' AND 
                                                                    learnerID = '" . $user->learnerID . "' AND 
                                                                    taskID = '" . $task->ID . "';"
                                                                );
                                                                $statusString = "";
                                                                switch ($learnerTask->status) {
                                                                    case "1":
                                                                        $statusString = "Pending";
                                                                        break;
                                                                    case "2":
                                                                        $statusString = "Submitted";
                                                                        break;
                                                                    case "3":
                                                                        $statusString = "Complete";
                                                                        break;
                                                                }
                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $task->name; ?></td>
                                                                    <td><?php echo $learnerTask->deadline != "No Deadline" ? date("jS F Y", $learnerTask->deadline) : $learnerTask->deadline; ?></td>
                                                                    <td><?php echo $statusString; ?></td>
                                                                    <td>
                                                                        <a href="task.php?tid=<?php echo $learnerTask->ID; ?>&cid=<?php echo $_GET['cid']; ?>" title="View Task"><i class="fas fa-search fa-lg"></i></a> &nbsp;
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
                                <script>
                                    $(function() {
                                        $('#taskList_<?php echo $key; ?>').DataTable({
                                            "order": [
                                                [2, 'asc']
                                            ],
                                            columnDefs: [{
                                                width: '50%',
                                                targets: 0
                                            }],
                                            "bLengthChange": false,
                                            paging: false,
                                            info: false,
                                            "bFilter": false
                                        });
                                    });
                                </script>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .table-responsive {
                overflow-x: hidden;
                /* Prevent horizontal scroll */
            }

            .table {
                width: 100%;
                table-layout: fixed;
                /* Ensures the table stays within its container */
                white-space: nowrap;
                /* Prevents text wrapping */
            }
        </style>


    </div>




    <script>
        function onReady(callback) {
            var intervalID = window.setInterval(checkReady, 500);

            function checkReady() {
                if (document.getElementsByTagName('body')[0] !== undefined) {
                    window.clearInterval(intervalID);
                    callback.call(this);
                }
            }
        }

        function show(id, value) {
            document.getElementById(id).style.display = value ? 'block' : 'none';
        }

        onReady(function() {
            show('page', true);
            show('loading', false);
        });
    </script>

    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "bLengthChange": false,
                "bFilter": false
            });
        });
    </script>

    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>
</body>

</html>