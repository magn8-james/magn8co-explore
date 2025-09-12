<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" .  $learnerCourse->courseID . "';");

$timeWidth = floor(((time() - $learnerCourse->start_date) / ($learnerCourse->end_date - $learnerCourse->start_date)) * 100);

$learnerTasks = $scdb->get_results("SELECT ID FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
$taskCount = count($learnerTasks);

$completeCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt2.ltid)) 
    FROM (SELECT lt.ID AS ltid, les.ID AS lesid, les.status
        FROM learner_tasks lt 
        LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID 
        WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' 
        AND lt.status = 3
        GROUP BY lt.ID
        HAVING min(les.status) > 1 OR lesid IS NULL
    ) AS lt2
;");

$partialCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt2.ltid)) 
    FROM (SELECT lt.ID AS ltid, les.ID AS lesid, les.status
        FROM learner_tasks lt 
        LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID 
        WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' 
        AND lt.status = 2
        GROUP BY lt.ID
        HAVING min(les.status) > 1 OR lesid IS NULL
    ) AS lt2
;");

$overdueCount = 0;

foreach ($learnerTasks as $task) 
{
    if (isTaskOverdue($task->ID)) 
    {
        $overdueCount++;
    }
}

$submitCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt.ID)) FROM learner_tasks lt LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' AND les.status <= 1;");
$criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = '1';");
$criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
$otjHours = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND evidenceStatus = 'Approved' AND active = 1;");
$otjHoursSubmitted = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND evidenceStatus = 'Pending' AND active = 1;");

$completeWidth = floor(($completeCount / $taskCount) * 100);
$partialWidth = floor(($partialCount / $taskCount) * 100);
$submitWidth = floor(($submitCount / $taskCount) * 100);
$overdueWidth = $overdueCount > 0 ? round(($overdueCount / $taskCount) * 100, 2) : 0;
$metWidth = floor(($criteriaMetCount / $criteriaTotalCount) * 100);
$hoursWidth = floor(($otjHours / $learnerCourse->otjHours) * 100);
$hoursSubmitWidth = floor(($otjHoursSubmitted / $learnerCourse->otjHours) * 100);
$hoursExpectedWidth = round(max(min((time() - $learnerCourse->start_date) / ($learnerCourse->end_date - $learnerCourse->start_date), 1) - ($otjHours / $learnerCourse->otjHours) - ($otjHoursSubmitted / $learnerCourse->otjHours), 0) * 100, 2);

$hoursExpectedValue = round(($hoursExpectedWidth / 100) * $learnerCourse->otjHours, 2);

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
<link href="../dist/css/custom.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <div class="page-wrapper">
            <div class="row mt-2">
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title d-flex justify-content-between"><?= $course->courseName; ?></h4>
                            <div class="row">
                                <div class="col-3"></div>
                                <div class="col-9">
                                    <div class="timeLabels d-flex justify-content-between">
                                        <div class="timeLabel"><?= date("jS F Y", $learnerCourse->start_date); ?></div>
                                        <div class="timeLabel"><?= $learnerCourse->start_date == $learnerCourse->end_date ? "No End Date" : date("jS F Y", $learnerCourse->end_date); ?></div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-3">
                                    <strong>Timeline:</strong>
                                </div>
                                <div class="col-9">
                                    <div class="timeBar" title="<?= $daysRemaining; ?> Days Remaining.">
                                        <div class="timePercent" style="width: <?= $timeWidth; ?>%;" title="<?= $daysPassed; ?> Days Passed."></div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-3">
                                    <strong>Tasks:</strong>
                                </div>
                                <div class="col-9">
                                    <div class="taskBar" title="<?= 100 - $completeWidth - $submitWidth; ?>% of Tasks Remaining.">
                                        <div class="taskPercent" style="width: <?= $completeWidth; ?>%;" title="<?= $completeWidth; ?>% of Tasks Complete."></div>
                                        <div class="partialPercent" style="width: <?= $partialWidth; ?>%;" title="<?= $partialWidth; ?>% of Tasks Partially Complete."></div>
                                        <div class="submitPercent" style="width: <?= $submitWidth; ?>%;" title="<?= $submitWidth; ?>% of Tasks Submitted."></div>
                                        <div class="overduePercent" style="width: <?= $overdueWidth; ?>%;" title="<?= $overdueWidth; ?>% of Tasks Overdue."></div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-3">
                                    <strong>Criteria:</strong>
                                </div>
                                <div class="col-9">
                                    <div class="taskBar" title="<?= 100 - $metWidth; ?>% of Criteria Remaining.">
                                        <div class="taskPercent" style="width: <?= $metWidth; ?>%;" title="<?= $metWidth; ?>% of Criteria Met."></div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-3">
                                    <strong>OTJ Hours:</strong>
                                </div>
                                <div class="col-9">
                                    <div class="taskBar" title="<?= 100 - $hoursWidth - $hoursSubmitWidth - $hoursExpectedWidth; ?>% of Hours Remaining.">
                                        <div class="taskPercent" style="width: <?= $hoursWidth; ?>%;" title="<?= $otjHours ?> Hours Completed. (<?= $hoursWidth; ?>%)"></div>
                                        <div class="submitPercent" style="width: <?= $hoursSubmitWidth; ?>%;" title="<?= $otjHoursSubmitted ?> Hours Submitted. (<?= $hoursSubmitWidth; ?>%)"></div>
                                        <div class="overduePercent" style="width: <?= $hoursExpectedWidth; ?>%;" title="<?= $hoursExpectedValue ?> Hours Behind Expected. (<?= $hoursExpectedWidth; ?>%)"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row py-1">
                                <div class="col-3"></div>
                                <div class="col-9">
                                    <div class="timeLabels d-flex justify-content-between">
                                        <div class="timeLabel"><?= $otjHours . " Hours"; ?></div>
                                        <div class="timeLabel"><?= $learnerCourse->otjHours . " Hours"; ?></div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-3 d-flex align-items-center">
                                    <strong>Tutor:</strong>
                                </div>
                                <div class="col-9 text-right">
                                    <?php
                                        $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $learnerCourse->staffID . "';");
                                    ?>
                                    <?= $user->firstName . " " . $user->lastName; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <label class="mb-0 mt-2"><strong>Notifications: </strong></label>
                            <?php
                            $notifications = $scdb->get_var("SELECT COUNT(ID) FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->ID . "' AND forLearner = 1;");
                            if ($notifications >= 1) {
                                $notifications = $scdb->get_results("SELECT * FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->ID . "' AND forLearner = 1;");
                                foreach ($notifications as $notification) 
                                {
                                    if ($notification->taskID != 0) 
                                    {
                                        $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $notification->taskID . "';");

                                        if ($learnerTask->custom == "0")
                                        {
                                            $task = $scdb->get_var("SELECT name FROM eps_tasks WHERE ID = '" . $learnerTask->taskID . "';");
                                        }
                                        else
                                        {
                                            $task = $scdb->get_var("SELECT name FROM eps_custom_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
                                        }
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
                                        <a href="task.php?tid=<?= $learnerTask->ID; ?>&cid=<?= $_GET['cid']; ?>&type=<?= $learnerTask->custom; ?>&chat=1">
                                        <?php
                                    }
                                        ?>
                                        <div class="notification mt-2">
                                            <?= $taskString . $text; ?>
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
                            $courseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $course->ID . "' ORDER BY courseOrder ASC;");
                            foreach ($courseModules as $key => $courseModule) 
                            {
                                $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $courseModule->moduleID . "';");
                                $learnerModule = $scdb->get_row("SELECT * FROM learner_modules WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "';");
                                if (!is_object($learnerModule))
                                {
                                    continue;
                                }
                                
                                if ($course->courseType == 1)
                                {
                                    $moduleTaskCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
                                    $moduleCompleteCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = 3;");
                                    $modulePartialCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = 2;");
                                    $moduleSubmitCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt.ID)) FROM learner_tasks lt LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' AND lt.moduleID = '" . $module->ID . "' AND les.status <= 1;");

                                    $moduleStatusClass = "";
                                    $moduleStatusString = "";

                                    if ($moduleSubmitCount >= 1) 
                                    {
                                        $moduleStatusClass = "submitted";
                                        $moduleStatusString = "<i class='fas fa-paper-plane'></i>";
                                    }
                                    else if ($moduleTaskCount == $moduleCompleteCount) 
                                    {
                                        $moduleStatusClass = "complete";
                                        $moduleStatusString = "<i class='fas fa-check'></i>";
                                    } 
                                    else if ($moduleTaskCount == ($moduleCompleteCount + $modulePartialCount)) 
                                    {
                                        $moduleStatusClass = "partial";
                                        $moduleStatusString = "<i class='fas fa-check'></i>";
                                    }
                                    else 
                                    {
                                        $moduleStatusString = "<i class='fas fa-clock'></i>";
                                    }
                                }
                            ?>
                                <div class="module mt-2" id="module_<?= $key + 1; ?>">
                                    <div class="moduleHeader">
                                        <div class="moduleTitle"><strong>Module <?= $key + 1; ?> | </strong><?= $module->moduleName; ?></div>
                                        <?php
                                            if ($course->courseType == 1)
                                            {
                                        ?>
                                                <div class="moduleStatus <?= $moduleStatusClass; ?>"><?= $moduleStatusString; ?></div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <?php
                                        if ($course->courseType == 1)
                                        {
                                    ?>
                                            <div class="moduleBody hidden" id="body_<?= $key + 1; ?>">
                                                <hr>
                                                <?php
                                                    $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->moduleID . "' ORDER BY ID ASC;");
                                                    foreach ($moduleTasks as $moduleTask) 
                                                    {
                                                        $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                                        $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE 
                                                            courseID = '" . $course->ID . "' AND 
                                                            moduleID = '" . $module->ID . "' AND 
                                                            learnerID = '" . $learnerCourse->learnerID . "' AND 
                                                            taskID = '" . $task->ID . "' AND
                                                            custom = '0'
                                                        ;");
                                                        if (!is_object($learnerTask))
                                                        {
                                                            continue;
                                                        }
                                                        $statusString = "";
                                                        $statusClass = "";
                                                        
                                                        $unmarkedSubmissions = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_submissions WHERE learnerTaskID = '" . $learnerTask->ID . "' AND status <= 2;");

                                                        if ($unmarkedSubmissions >= 1)
                                                        {
                                                            $statusString = "<i class='fas fa-paper-plane'></i>";
                                                            $statusClass = "submitted";
                                                        }
                                                        else
                                                        {
                                                            switch ($learnerTask->status) 
                                                            {
                                                                case "1":
                                                                    $statusString = "<i class='fas fa-clock'></i>";
                                                                    break;
                                                                case "2":
                                                                    $statusString = "<i class='fas fa-check'></i>";
                                                                    $statusClass = "partial";
                                                                    break;
                                                                case "3":
                                                                    $statusString = "<i class='fas fa-check'></i>";
                                                                    $statusClass = "complete";
                                                                    break;
                                                            }
                                                        }
                                                ?>
                                                        <div class="taskRow mt-1">
                                                            <div class="taskName"><?= $task->name; ?></div>
                                                            <div class="taskStatus <?= $statusClass; ?>"><?= $statusString; ?></div>
                                                        </div>
                                                <?php
                                                    }

                                                    $customTasks = $scdb->get_results("SELECT * FROM learner_tasks WHERE 
                                                        courseID = '" . $course->ID . "' AND 
                                                        moduleID = '" . $module->ID . "' AND 
                                                        learnerID = '" . $learnerCourse->learnerID . "' AND 
                                                        custom = 1
                                                    ;");

                                                    foreach ($customTasks as $customTask) 
                                                    {
                                                        $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" . $customTask->taskID . "';");
                                                        
                                                        $statusString = "";
                                                        $statusClass = "";
                                                        
                                                        switch ($customTask->status) 
                                                        {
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
                                                            <div class="taskName"><?= $task->name; ?></div>
                                                            <div class="taskStatus <?= $statusClass; ?>"><?= $statusString; ?></div>
                                                        </div>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                                <script>
                                    $("#module_<?= $key + 1; ?>").click(function() {
                                        $("#body_<?= $key + 1; ?>").toggleClass("hidden");
                                    });
                                </script>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="col-8">
                    <?php
                        $learnerModules = $scdb->get_results("SELECT * FROM learner_modules WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND active = 1;");
                        foreach ($learnerModules as $key => $learnerModule) 
                        {
                            $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $learnerModule->moduleID . "';");
                            $courseModule = $scdb->get_row("SELECT * FROM eps_course_modules WHERE courseID = '" . $learnerModule->courseID . "' AND moduleID = '" . $learnerModule->moduleID . "';");

                            $prerequisite = $scdb->get_row("SELECT * FROM learner_modules WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND moduleID = '" . $learnerModule->prerequisite . "';");
                            
                            switch ($courseModule->mandatoryType) 
                            {
                                case '1':
                                    $mandatoryType = "Mandatory";
                                    break;
                                case '2':
                                    $mandatoryType = "Optional";
                                    break;
                                case '3':
                                    $mandatoryType = "Additional";
                                    break;
                            }

                            if (($learnerModule->prerequisite == 0 || ($learnerModule->prerequisite >= 1 && $prerequisite->completed >= 1)) && !($courseModule->revealType == 2 && $courseModule->revealDelay > ((time() - $learnerCourse->start_date) / 86400))) 
                            {
                    ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title"><strong>Module <?= $key + 1; ?> | </strong> <?= $module->moduleName; ?></h4>
                                        
                                        <div class="moduleTabs mb-2">
                                            <?php 
                                                if ($course->courseType == 1) echo "<div class='moduleTab' data-tab='tasks'>Tasks</div>";
                                                if ($course->courseType == 1 || $course->useModuleCriteria == 1) echo "<div class='moduleTab' data-tab='progress'>Progress</div>";
                                            ?>
                                            <div class="moduleTab" data-tab="details">Details</div>
                                        </div>

                                        <div class="moduleContents">
                                            <div class="moduleContent hidden" data-tab="tasks">
                                                <?php
                                                    $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->moduleID . "' ORDER BY ID ASC;");
                                                    $customTasks = $scdb->get_results("SELECT * FROM learner_tasks WHERE 
                                                        courseID = '" . $course->ID . "' AND 
                                                        moduleID = '" . $module->ID . "' AND 
                                                        learnerID = '" . $learnerCourse->learnerID . "' AND 
                                                        custom = 1
                                                    ;");

                                                    if (is_array($moduleTasks) || is_array($customTasks))
                                                    {
                                                ?>
                                                        <table class="table display table-bordered table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Task</th>
                                                                    <th>Due</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    foreach ($moduleTasks as $moduleTask) 
                                                                    {
                                                                        $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                                                        $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE 
                                                                            courseID = '" . $learnerCourse->courseID . "' AND 
                                                                            moduleID = '" . $module->ID . "' AND 
                                                                            learnerID = '" . $learnerCourse->learnerID . "' AND 
                                                                            taskID = '" . $moduleTask->taskID . "' AND 
                                                                            custom = 0
                                                                        ;");
                                                                        
                                                                        if (!is_object($learnerTask))
                                                                        {
                                                                            continue;
                                                                        }

                                                                        $unmarkedSubmissions = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_submissions WHERE learnerTaskID = '" . $learnerTask->ID . "' AND status <= 2;");

                                                                        $statusString = "";
                                                                        if ($unmarkedSubmissions >= 1)
                                                                        {
                                                                            $statusString = "Submitted";
                                                                        }
                                                                        else
                                                                        {
                                                                            switch ($learnerTask->status) 
                                                                            {
                                                                                case "1":
                                                                                    $statusString = "Pending";
                                                                                    break;
                                                                                case "2":
                                                                                    $statusString = "Referred back";
                                                                                    break;
                                                                                case "3":
                                                                                    $statusString = "Complete";
                                                                                    break;
                                                                            }
                                                                        }
                                                                ?>
                                                                        <tr>
                                                                            <td class="text-left"><a href="task.php?tid=<?= $learnerTask->ID; ?>&cid=<?= $_GET['cid']; ?>&type=0" style="color: #4444AA; text-decoration: underline;" title="View Task"><?= $task->name; ?></a></td>
                                                                            <td><?= ($deadline = getTaskDeadline($learnerTask->ID)) === false ? $learnerTask->deadline : $deadline; ?></td>
                                                                            <td><?= $statusString; ?></td>
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                    
                                                                    foreach ($customTasks as $customTask) 
                                                                    {
                                                                        $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" . $customTask->taskID . "';");

                                                                        $unmarkedSubmissions = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_submissions WHERE learnerTaskID = '" . $customTask->ID . "' AND status <= 2;");

                                                                        $statusString = "";
                                                                        if ($unmarkedSubmissions >= 1)
                                                                        {
                                                                            $statusString = "Submitted";
                                                                        }
                                                                        else
                                                                        {
                                                                            switch ($customTask->status) 
                                                                            {
                                                                                case "1":
                                                                                    $statusString = "Pending";
                                                                                    break;
                                                                                case "2":
                                                                                    $statusString = "Referred back";
                                                                                    break;
                                                                                case "3":
                                                                                    $statusString = "Complete";
                                                                                    break;
                                                                            }
                                                                        }
                                                                ?>
                                                                        <tr>
                                                                            <td class="text-left"><a href="task.php?tid=<?= $customTask->ID; ?>&cid=<?= $_GET['cid']; ?>&type=1" style="color: #4444AA; text-decoration: underline;" title="View Task"><?= $task->name; ?></a></td>
                                                                            <td><?= getTaskDeadline($learnerTask->ID); ?></td>
                                                                            <td><?= $statusString; ?></td>
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                <?php
                                                    }
                                                    else
                                                    {
                                                ?>
                                                        <div class="text-center">This unit does not have any tasks.</div>
                                                <?php
                                                    }
                                                ?>
                                            </div>

                                            <?php
                                                if ($course->useModuleCriteria == 1)
                                                {
                                                    $learnerTasks = $scdb->get_results("SELECT ID FROM learner_tasks WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND moduleID = '" . $courseModule->moduleID . "';");
                                                    $taskCount = count($learnerTasks);

                                                    $completeCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt2.ltid)) 
                                                        FROM (SELECT lt.ID AS ltid, les.ID AS lesid, les.status
                                                            FROM learner_tasks lt 
                                                            LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID 
                                                            WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' 
                                                            AND lt.status = 3
                                                            AND lt.moduleID = '" . $courseModule->moduleID . "'
                                                            GROUP BY lt.ID
                                                            HAVING min(les.status) > 1 OR lesid IS NULL
                                                        ) AS lt2
                                                    ;");

                                                    $partialCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt2.ltid)) 
                                                        FROM (SELECT lt.ID AS ltid, les.ID AS lesid, les.status
                                                            FROM learner_tasks lt 
                                                            LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID 
                                                            WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' 
                                                            AND lt.status = 2
                                                            AND lt.moduleID = '" . $courseModule->moduleID . "'
                                                            GROUP BY lt.ID
                                                            HAVING min(les.status) > 1 OR lesid IS NULL
                                                        ) AS lt2
                                                    ;");

                                                    $submitCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt.ID)) 
                                                        FROM learner_tasks lt 
                                                        LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID 
                                                        WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' 
                                                        AND les.status <= 1
                                                    ;");

                                                    $overdueCount = 0;

                                                    foreach ($learnerTasks as $task) 
                                                    {
                                                        if (isTaskOverdue($task->ID)) 
                                                        {
                                                            $overdueCount++;
                                                        }
                                                    }

                                                    $criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND moduleID = '" . $courseModule->moduleID . "' AND status = '1';");
                                                    $criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM eps_module_criteria WHERE moduleID = '" . $courseModule->moduleID . "';");

                                                    $completeWidth = $completeCount > 0 ? round(($completeCount / $taskCount) * 100, 2) : 0;
                                                    $partialWidth = $partialCount > 0 ? round(($partialCount / $taskCount) * 100, 2) : 0;
                                                    $submitWidth = $submitCount > 0 ? round(($submitCount / $taskCount) * 100, 2) : 0;
                                                    $overdueWidth = $overdueCount > 0 ? round(($overdueCount / $taskCount) * 100, 2) : 0;
                                                    $metWidth = $criteriaMetCount > 0 ? round(($criteriaMetCount / $criteriaTotalCount) * 100, 2) : 0;
                                            ?>
                                                    <div class="moduleContent hidden" data-tab="progress">
                                                        <hr class="my-0">
                                                        <div class="row py-2">
                                                            <div class="col-8 d-flex align-items-center"><strong>Tasks:</strong></div>
                                                            <div class="col-4">
                                                                <div class="taskBar" title="<?= 100 - $completeWidth - $partialWidth - $submitWidth - $overdueWidth; ?>% of Tasks Remaining.">
                                                                    <div class="taskPercent" style="width: <?= $completeWidth; ?>%;" title="<?= $completeWidth; ?>% of Tasks Complete."></div>
                                                                    <div class="partialPercent" style="width: <?= $partialWidth; ?>%;" title="<?= $partialWidth; ?>% of Tasks Referred back."></div>
                                                                    <div class="submitPercent" style="width: <?= $submitWidth; ?>%;" title="<?= $submitWidth; ?>% of Tasks Submitted."></div>
                                                                    <div class="overduePercent" style="width: <?= $overdueWidth; ?>%;" title="<?= $overdueWidth; ?>% of Tasks Overdue."></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr class="my-0">
                                                        <div class="row py-2">
                                                            <div class="col-8 d-flex align-items-center"><strong>Criteria:</strong></div>
                                                            <div class="col-4">
                                                                <div class="taskBar" title="<?= 100 - $metWidth; ?>% of Criteria Remaining.">
                                                                    <div class="taskPercent" style="width: <?= $metWidth; ?>%;" title="<?= $metWidth; ?>% of Criteria Met."></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr class="my-0">
                                                    </div>
                                            <?php
                                                }
                                            ?>

                                            <div class="moduleContent hidden" data-tab="details">
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Unit Name:</strong></div>
                                                    <div class="col-8 text-right"><?= $module->moduleName ?: "No Name"; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Unit Requirement:</strong></div>
                                                    <div class="col-8 text-right"><?= $mandatoryType ?: "No Requirement"; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Unit Description:</strong></div>
                                                    <div class="col-8 text-right"><?= $module->moduleDescription ?: "No Description"; ?></div>
                                                </div>
                                                <hr class="my-0">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    $(function() 
                                    {
                                        $('#taskList_<?= $key; ?>').DataTable(
                                        {
                                            "order":
                                            [
                                                [2, 'asc']
                                            ],
                                            columnDefs: [
                                            {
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

        <script>
            $(document).on("click", ".moduleTab", function ()
            {
                $(this).parent().children().removeClass("moduleTabActive");
                $(this).addClass("moduleTabActive");

                let tab = $(this).data("tab");

                $(this).parent().next().children().addClass("hidden");
                $(this).parent().next().find(".moduleContent[data-tab='" + tab + "']").removeClass("hidden");
            });

            $(document).ready(function() 
            {
                $('.moduleTabs').each(function() 
                {
                    $(this).children().first().addClass('moduleTabActive');

                    let tab = $(this).children().first().data("tab");

                    $(this).next().children().addClass("hidden");
                    $(this).next().find(".moduleContent[data-tab='" + tab + "']").removeClass("hidden");
                });
            });
        </script>

        <style>
            .table-responsive {
                overflow-x: hidden;
                /* Prevent horizontal scroll */
            }

            .table {
                width: 100%;
                table-layout: fixed;
                text-wrap: pretty;
            }
        </style>
    </div>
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

    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>