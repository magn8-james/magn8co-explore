<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $cid . "';");
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $learnerCourse->courseID . "';");
$cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");

$learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");
$learnerName = $learner->firstName . ' ' . $learner->lastName;

$timeWidth = floor(((time() - $learnerCourse->start_date) / ($learnerCourse->end_date - $learnerCourse->start_date)) * 100);
$daysPassed = floor((time() - $learnerCourse->start_date) / 86400);
$daysRemaining = floor(($learnerCourse->end_date - $learnerCourse->start_date) / 86400) - $daysPassed;

$learnerTasks = $scdb->get_results("SELECT ID FROM learner_tasks WHERE learnerCourseID = '" . $learnerCourse->ID . "';");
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

$submitCount = $scdb->get_var("SELECT COUNT(DISTINCT(lt.ID)) FROM learner_tasks lt LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' AND les.status <= 1;");

$overdueCount = 0;

foreach ($learnerTasks as $task) 
{
    if (isTaskOverdue($task->ID)) 
    {
        $overdueCount++;
    }
}

$criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = '1';");
$criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
$otjHours = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE leadID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND evidenceStatus = 'Approved';");
$otjHoursSubmitted = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE leadID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND evidenceStatus = 'Pending';");

$completeWidth = $completeCount > 0 ? round(($completeCount / $taskCount) * 100, 2) : 0;
$partialWidth = $partialCount > 0 ? round(($partialCount / $taskCount) * 100, 2) : 0;
$submitWidth = $submitCount > 0 ? round(($submitCount / $taskCount) * 100, 2) : 0;
$overdueWidth = $overdueCount > 0 ? round(($overdueCount / $taskCount) * 100, 2) : 0;
$metWidth = $criteriaMetCount > 0 ? round(($criteriaMetCount / $criteriaTotalCount) * 100, 2) : 0;
$hoursWidth = $otjHours > 0 ? round(($otjHours / $course->otjHours) * 100, 2) : 0;
$hoursSubmitWidth = $otjHoursSubmitted > 0 ? round(($otjHoursSubmitted / $course->otjHours) * 100, 2) : 0;

?>

<div class="row mt-2">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between mb-0">
                    <div><?= $course->courseName; ?></div>
                </h4>
                <div class="row">
                    <div class="col-3"></div>
                    <div class="col-9">
                        <div class="timeLabels d-flex justify-content-between">
                            <div class="timeLabel"><?= $learnerCourse ? date("jS F Y", $learnerCourse->start_date) : date("jS F Y"); ?></div>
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
                        <div class="taskBar" title="<?= $daysRemaining; ?> Days Remaining.">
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
                        <div class="taskBar" title="<?= 100 - $completeWidth - $partialWidth - $submitWidth - $overdueWidth; ?>% of Tasks Remaining.">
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
                        <div class="taskBar" title="<?= 100 - $hoursWidth - $hoursSubmitWidth; ?>% of Hours Remaining.">
                            <div class="taskPercent" style="width: <?= $hoursWidth; ?>%;" title="<?= $hoursWidth; ?>% of Hours Complete."></div>
                            <div class="submitPercent" style="width: <?= $hoursSubmitWidth; ?>%;" title="<?= $hoursSubmitWidth; ?>% of Hours Submitted."></div>
                        </div>
                    </div>
                </div>
                <hr class="mt-0 mb-2">
                <?php
                    $notifications = $scdb->get_var("SELECT COUNT(ID) FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->ID . "' AND forLearner = 0;");
                    
                    if ($notifications >= 1 && $aul != 22) 
                    {
                ?>
                        <label class="mb-1"><strong>Notifications: </strong></label>
                <?php
                        $notifications = $scdb->get_results("SELECT * FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $learnerCourse->ID . "' AND forLearner = 0;");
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
                                $taskString = "<strong>" . $task . "</strong><br>";
                            }

                            $text = "";
                            switch ($notification->type) 
                            {
                                case "1":
                                    $text = "The learner sent a message.";
                                    break;
                                case "2":
                                    $text = "The learner submitted their work.";
                                    break;
                                case "5":
                                    $text = "The learner booked a meeting.";
                                    break;
                                case "6":
                                    $text = "The learner cancelled a meeting.";
                                    break;
                                case "7":
                                    $text = "The learner confirmed a meeting.";
                                    break;
                                case "8":
                                    $text = "IQA Have sent a message.";
                                    break;
                                default:
                                    break;
                            }

                            if ($notification->taskID != 0) 
                            {
                ?>
                                <a href="view-learner-task.php?tid=<?= $learnerTask->ID; ?>&cid=<?= $_GET['cid']; ?>&chat=1">
                <?php
                            }
                ?>
                            <div class="notification mt-2">
                                <?= $taskString . $text; ?>
                            </div>
                <?php
                            if ($notification->taskID != 0) 
                            {
                ?>
                                </a>
                <?php
                            }
                        }
                    } 
                    else 
                    {
                ?>
                        <label class="mb-1"><strong>Notifications: </strong></label>
                        <div class="notification">No Notifications</div>
                <?php
                    }
                ?>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between mb-0">
                    <div>Details</div>
                </h4>
                <hr class="mt-2 mb-0">
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>IQA Staff:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php
                            $cohortStaff = $scdb->get_var("SELECT staffID FROM eps_course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");
                            $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $cohortStaff . "';");
                            
                            echo is_object($user) ? $user->firstName . " " . $user->lastName : "None";
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>Tutor:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php 
                            if ($aul == 22)
                            {
                                $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $learnerCourse->staffID . "';");
                        ?>
                                <?= $user->firstName . " " . $user->lastName; ?>
                        <?php
                            }
                            else
                            {
                        ?>
                                <select class="form-control" id="newTutor">
                                    <option value="" selected>--- Please Select ---</option>
                                    <?php
                                        $users = $scdb->get_results("SELECT userID, firstName, lastName FROM admin_users;");
                                        foreach ($users as $user) 
                                        {
                                    ?>
                                            <option value="<?= $user->userID; ?>" <?= $learnerCourse->staffID == $user->userID ? "selected" : null; ?>><?= $user->firstName . " " . $user->lastName; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <script>
                    $("#newTutor").change(function() 
                    {
                        let tutorID = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'change-course-tutor.php',
                            data: 
                            {
                                courseID: <?= $learnerCourse->ID; ?>,
                                tutorID: tutorID
                            },
                            success: function(data) 
                            {
                                console.log("SUCCESS");

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Tutor Updated',
                                    text: 'The course assessor has been updated successfully.',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });
                </script>
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>Working At:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php 
                            if ($aul == 22)
                            {
                                switch ($learnerCourse->workingGrade) 
                                {
                                    case 1:
                                        $workingGrade = "Pass";
                                        break;
                                    case 2:
                                        $workingGrade = "Merit";
                                        break;
                                    case 3:
                                        $workingGrade = "Distinction";
                                        break;
                                    default:
                                        $workingGrade = "No Info";
                                        break;
                                }

                                echo $workingGrade;
                            }
                            else
                            {
                        ?>
                                <select class="form-control" id="changeGrade">
                                    <option value="1" <?= $learnerCourse->workingGrade == 1 ? "selected" : null; ?>>Pass</option>
                                    <option value="2" <?= $learnerCourse->workingGrade == 2 ? "selected" : null; ?>>Merit</option>
                                    <option value="3" <?= $learnerCourse->workingGrade == 3 ? "selected" : null; ?>>Distinction</option>
                                </select>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <script>
                    $("#changeGrade").change(function() 
                    {
                        let gradeID = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'change-course-grade.php',
                            data: 
                            {
                                courseID: <?= $learnerCourse->ID; ?>,
                                gradeID: gradeID
                            },
                            success: function(data) 
                            {
                                console.log("SUCCESS");

                                Swal.fire(
                                {
                                    icon: 'success',
                                    title: 'Grade Updated',
                                    text: 'The course working at grade has been updated successfully.',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });
                </script>
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>Course Status:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php 
                            if ($aul == 22)
                            {
                                $status = $scdb->get_var("SELECT status FROM eps_course_statuses WHERE ID = '" . $learnerCourse->status . "';");
                                echo $status;
                            }
                            else
                            {
                        ?>
                                <select class="form-control" id="changeStatus">
                                    <?php
                                        $options = $scdb->get_results("SELECT * FROM eps_course_statuses WHERE active = '1' OR ID = '" . $learnerCourse->status . "';");
                                        foreach ($options as $option)
                                        {
                                    ?>
                                            <option value="<?= $option->ID; ?>" <?= $learnerCourse->status == $option->ID ? "selected" : null; ?>><?= $option->status; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <script>
                    $("#changeStatus").change(function() 
                    {
                        let statusID = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'change-course-status.php',
                            data: 
                            {
                                courseID: <?= $learnerCourse->ID; ?>,
                                statusID: statusID
                            },
                            success: function(data) 
                            {
                                console.log("SUCCESS");

                                Swal.fire(
                                {
                                    icon: 'success',
                                    title: 'Status Updated',
                                    text: 'The course status has been updated successfully.',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });
                </script>
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>Start Date:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php 
                            if ($aul == 22)
                            {
                                $startDate = date("jS M Y", $learnerCourse->start_date);
                                echo $startDate;
                            }
                            else
                            {
                        ?>
                                <input type="date" class="form-control" id="changeStartDate" value="<?= $learnerCourse->start_date != 0 ? date("Y-m-d", $learnerCourse->start_date) : null; ?>">
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <script>
                    $("#changeStartDate").change(function() 
                    {
                        let startDate = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'change-course-start-date.php',
                            data: 
                            {
                                courseID: <?= $learnerCourse->ID; ?>,
                                startDate: startDate
                            },
                            success: function(data) 
                            {
                                console.log("SUCCESS");

                                Swal.fire(
                                {
                                    icon: 'success',
                                    title: 'Start Date Updated',
                                    text: 'The course start date has been updated successfully.',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });
                </script>
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>End Date:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php 
                            if ($aul == 22)
                            {
                                $endDate = date("jS M Y", $learnerCourse->end_date);
                                $endDate;
                            }
                            else
                            {
                        ?>
                                <input type="date" class="form-control" id="changeEndDate" value="<?= $learnerCourse->end_date != 0 ? date("Y-m-d", $learnerCourse->end_date) : null; ?>">
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <script>
                    $("#changeEndDate").change(function() 
                    {
                        let endDate = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'change-course-end-date.php',
                            data: 
                            {
                                courseID: <?= $learnerCourse->ID; ?>,
                                endDate: endDate
                            },
                            success: function(data) 
                            {
                                console.log("SUCCESS");

                                Swal.fire(
                                {
                                    icon: 'success',
                                    title: 'End Date Updated',
                                    text: 'The course end date has been updated successfully.',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });
                </script>
                <div class="row py-2">
                    <div class="col-3 d-flex align-items-center">
                        <strong>Actual End Date:</strong>
                    </div>
                    <div class="col-9 text-right">
                        <?php 
                            if ($aul == 22)
                            {
                                $endDate = date("jS M Y", $learnerCourse->actualEndDate);
                                echo $endDate;
                            }
                            else
                            {
                        ?>
                                <input type="date" class="form-control" id="changeActualEndDate" value="<?= $learnerCourse->actualEndDate != 0 ? date("Y-m-d", $learnerCourse->actualEndDate) : null; ?>">
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <script>
                    $("#changeActualEndDate").change(function() 
                    {
                        let endDate = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'change-course-actual-end-date.php',
                            data: 
                            {
                                courseID: <?= $learnerCourse->ID; ?>,
                                endDate: endDate
                            },
                            success: function(data) 
                            {
                                console.log("SUCCESS");

                                Swal.fire(
                                {
                                    icon: 'success',
                                    title: 'Actual End Date Updated',
                                    text: 'The course actual end date has been updated successfully.',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });
                </script>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between mb-0">
                    <div>Course Modules</div>
                </h4>
                <?php
                    $courseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $course->ID . "' ORDER BY courseOrder ASC;");
                    foreach ($courseModules as $key => $courseModule) 
                    {
                        $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $courseModule->moduleID . "';");
                        $learnerModule = $scdb->get_row("SELECT * FROM learner_modules WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND moduleID = '" . $module->ID . "';");
                        if (!is_object($learnerModule)) continue;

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
                ?>
                        <div class="module mt-2" id="module_<?= $key + 1; ?>">
                            <div class="moduleHeader">
                                <div class="moduleTitle"><strong>Module <?= $key + 1; ?> | </strong><?= $module->moduleName; ?></div>
                                <div class="moduleStatus <?= $moduleStatusClass; ?>"><?= $moduleStatusString; ?></div>
                            </div>
                            <div class="moduleBody hidden" id="body_<?= $key + 1; ?>">
                                <hr>
                                <?php
                                    $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->moduleID . "' ORDER BY ID ASC;");
                                    foreach ($moduleTasks as $moduleTask) 
                                    {
                                        $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                        $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE 
                                            learnerCourseID = '" . $learnerCourse->ID . "' AND 
                                            moduleID = '" . $module->ID . "' AND 
                                            taskID = '" . $task->ID . "' AND 
                                            custom = 0
                                        ;");

                                        if (!is_object($learnerTask)) continue;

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
                                        learnerCourseID = '" . $learnerCourse->ID . "' AND
                                        moduleID = '" . $module->ID . "' AND 
                                        learnerID = '" . $learnerCourse->learnerID . "' AND 
                                        custom = 1
                                    ;");

                                    foreach ($customTasks as $customTask) 
                                    {
                                        $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" . $customTask->taskID . "';");
                                        $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE 
                                            learnerCourseID = '" . $learnerCourse->ID . "' AND 
                                            moduleID = '" . $module->ID . "' AND 
                                            taskID = '" . $task->ID . "' AND 
                                            custom = 0
                                        ;");

                                        if (!is_object($learnerTask)) continue;
                                        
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
                        </div>
                        <script>
                            $("#module_<?= $key + 1; ?>").click(function() 
                            {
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
                
                $prerequisite = $scdb->get_row("SELECT completed, moduleID FROM learner_modules WHERE learnerID = '" . $learnerCourse->learnerID . "' AND courseID = '" . $course->ID . "' AND moduleID = '" . $learnerModule->prerequisite . "';");
                $prerequisiteName = $scdb->get_var("SELECT moduleName FROM eps_modules WHERE ID = '" . $prerequisite->moduleID . "';");
                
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
        ?>
                <div class="card <?= ($learnerModule->prerequisite >= 1 && $prerequisite->completed == 0) || ($courseModule->revealType == 2 && $courseModule->revealDelay > ((time() - $learnerCourse->start_date) / 86400)) ? "bg-dark" : null; ?>">
                    <div class="card-body">
                        <h4 class="card-title section_title d-flex justify-content-between">
                            <strong>Module <?= $key + 1; ?></strong> <?= $module->moduleName; ?>
                            <?php 
                                if ($aul != 22)
                                {
                            ?>
                                    <a href="add-task-to-learner-course.php?lcid=<?= $cid; ?>&cid=<?= $course->ID; ?>&mid=<?= $courseModule->moduleID; ?>&lid=<?= $learnerCourse->learnerID; ?>" title="Add Task"><i class="fas fa-plus fa-lg" style="color: white;"></i></a>
                            <?php
                                }
                            ?>
                        </h4>
                        <?php
                            if ($learnerModule->prerequisite >= 1 && $prerequisite->completed == 0) 
                            {
                        ?>
                                <h5><strong>Hidden:</strong></h5>
                                <p>Reveals tasks to learner after completing <strong><?= $prerequisiteName; ?></strong></p>
                        <?php
                            }
                            else if ($courseModule->revealType == 2 && $courseModule->revealDelay > ((time() - $learnerCourse->start_date) / 86400))
                            {
                                $timeRemaining = ceil($courseModule->revealDelay - ((time() - $learnerCourse->start_date) / 86400));
                        ?>
                                <h5><strong>Hidden:</strong></h5>
                                <p>Reveals tasks in <strong><?= $timeRemaining; ?> Days.</strong></p>
                        <?php
                            }
                        ?>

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
                                                            courseID = '" . $course->ID . "' AND 
                                                            moduleID = '" . $module->ID . "' AND 
                                                            learnerID = '" . $learnerCourse->learnerID . "' AND 
                                                            taskID = '" . $moduleTask->taskID . "' AND 
                                                            custom = 0
                                                        ;");

                                                        if (!is_object($learnerTask)) continue;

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
                                                            <td class="text-left"><a
                                                                    href="view-learner-task.php?tid=<?php echo $learnerTask->ID; ?>&cid=<?php echo $_GET['cid']; ?>&type=0"
                                                                    title="View Task"><?php echo $task->name; ?></a></td>
                                                            <td><?= getTaskDeadline($learnerTask->ID); ?></td>
                                                            <td><?php echo $statusString; ?></td>
                                                        </tr>
                                                <?php
                                                    }

                                                    foreach ($customTasks as $customTask) 
                                                    {
                                                        $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" . $customTask->taskID . "';");

                                                        $statusString = "";
                                                        switch ($customTask->status) 
                                                        {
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
                                                            <td class="text-left"><a href="view-learner-task.php?tid=<?php echo $customTask->ID; ?>&cid=<?php echo $_GET['cid']; ?>&type=1" title="View Task"><?php echo $task->name; ?></a></td>
                                                            <?php
                                                                if ($learnerModule->prerequisite >= 1 && $prerequisite->completed == 0) 
                                                                {
                                                            ?>
                                                                    <td>Reveals after completing <?php echo $prerequisite->moduleName; ?></td>
                                                            <?php
                                                                } 
                                                                else 
                                                                {
                                                            ?>
                                                                    <td><?php echo $customTask->deadline != "No Deadline" ? date("jS M Y", $customTask->deadline) : $customTask->deadline; ?></td>
                                                            <?php
                                                                }
                                                            ?>
                                                            <td><?php echo $statusString; ?></td>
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
                                        <div class="text-center">This module does not have any tasks.</div>
                                <?php
                                    }
                                ?>
                            </div>

                            <div class="moduleContent hidden" data-tab="progress">
                                <hr class="my-0">
                                <?php
                                    if ($course->courseType == 1) 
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

                                        $completeWidth = $completeCount > 0 ? round(($completeCount / $taskCount) * 100, 2) : 0;
                                        $partialWidth = $partialCount > 0 ? round(($partialCount / $taskCount) * 100, 2) : 0;
                                        $submitWidth = $submitCount > 0 ? round(($submitCount / $taskCount) * 100, 2) : 0;
                                        $overdueWidth = $overdueCount > 0 ? round(($overdueCount / $taskCount) * 100, 2) : 0;
                                ?>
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
                                <?php
                                    }

                                    if ($course->useModuleCriteria == 1) 
                                    {
                                        $criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND moduleID = '" . $courseModule->moduleID . "' AND status = '1';");
                                        $criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM eps_module_criteria WHERE moduleID = '" . $courseModule->moduleID . "';");
                                        $metWidth = $criteriaMetCount > 0 ? round(($criteriaMetCount / $criteriaTotalCount) * 100, 2) : 0;
                                ?>
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Criteria:</strong></div>
                                            <div class="col-4">
                                                <div class="taskBar" title="<?= 100 - $metWidth; ?>% of Criteria Remaining.">
                                                    <div class="taskPercent" style="width: <?= $metWidth; ?>%;" title="<?= $metWidth; ?>% of Criteria Met."></div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                        if ($auid == $learnerCourse->staffID) 
                                        {
                                            if ($learnerModule->status == 1) 
                                            {
                                                $content = "<textarea class='form-control acceptDetails mb-2' rows='3' data-learnermoduleid='" . $learnerModule->ID . "' placeholder='Details...'></textarea><button type='button' class='btn btn-block btn-success acceptUnit' data-learnermoduleid='" . $learnerModule->ID . "'>Accept Unit</button>";
                                            } 
                                            else 
                                            {
                                                $content = "This unit has been accepted.<br>" . $learnerModule->acceptDetails;
                                            }
                                ?>
                                            <div class="row py-2">
                                                <div class="col-8 d-flex align-items-center"><strong>Accept Unit:</strong></div>
                                                <div class="col-4 text-right">
                                                    <?= $content; ?>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                <?php
                                        }

                                        if ($auid == $cohort->staffID) 
                                        {
                                            if ($learnerModule->status == 1) 
                                            {
                                                $content = "This unit has not yet been accepted by the tutor.";
                                            } 
                                            else if ($learnerModule->status == 2) 
                                            {
                                                $content = "<textarea class='form-control approveDetails mb-2' rows='3' data-learnermoduleid='" . $learnerModule->ID . "' placeholder='Details...'></textarea><button type='button' class='btn btn-block btn-success approveUnit' data-learnermoduleid='" . $learnerModule->ID . "'>Approve Unit</button>";
                                            } 
                                            else if ($learnerModule->status == 3) 
                                            {
                                                $content = "This unit has been approved.<br>" . $learnerModule->approveDetails;
                                            }
                                ?>
                                            <div class="row py-2">
                                                <div class="col-8 d-flex align-items-center approveUnitFinder" data-learnermoduleid='<?= $learnerModule->ID; ?>'><strong>Approve Unit:</strong></div>
                                                <div class="col-4 text-right">
                                                    <?= $content; ?>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                <?php
                                        }
                                    }
                                ?>
                            </div>

                            <div class="moduleContent hidden" data-tab="details">
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Unit Name:</strong></div>
                                    <div class="col-8 text-right"><?= $module->moduleName ?: "No Name"; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Unit Requirement:</strong>
                                    </div>
                                    <div class="col-8 text-right"><?= $mandatoryType ?: "No Requirement"; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Unit Description:</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?= $module->moduleDescription ?: "No Description"; ?></div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        ?>
    </div>
</div>

<script>
    $(document).on("click", ".moduleTab", function() {
        $(this).parent().children().removeClass("moduleTabActive");
        $(this).addClass("moduleTabActive");

        let tab = $(this).data("tab");

        $(this).parent().next().children().addClass("hidden");
        $(this).parent().next().find(".moduleContent[data-tab='" + tab + "']").removeClass("hidden");
    });

    $(document).ready(function() {
        $('.moduleTabs').each(function() {
            $(this).children().first().addClass('moduleTabActive');

            let tab = $(this).children().first().data("tab");

            $(this).next().children().addClass("hidden");
            $(this).next().find(".moduleContent[data-tab='" + tab + "']").removeClass("hidden");
        });
    });

    $(document).on("click", ".acceptUnit", function() {
        let button = $(this);
        let learnerModuleID = $(button).data("learnermoduleid");

        let details = $(".acceptDetails[data-learnermoduleid='" + learnerModuleID + "']").val();

        $.ajax({
            type: 'POST',
            url: 'eps-change-module-status.php',
            data: {
                moduleID: learnerModuleID,
                newStatus: 2,
                details: details
            },
            success: function(html) {
                $(button).parent().html("This unit has been accepted.<br>" + details);

                if ($(".approveUnitFinder[data-learnermoduleid=" + learnerModuleID + "]")
                    .length) {
                    $(".approveUnitFinder[data-learnermoduleid=" + learnerModuleID + "]").next()
                        .html(
                            "<textarea class='form-control approveDetails mb-2' rows='3' data-learnermoduleid='" +
                            learnerModuleID +
                            "' placeholder='Details...'></textarea><button type='button' class='btn btn-block btn-success approveUnit' data-learnermoduleid='" +
                            learnerModuleID + "'>Approve Unit</button>");
                }
            }
        });
    });

    $(document).on("click", ".approveUnit", function() {
        let button = $(this);
        let learnerModuleID = $(button).data("learnermoduleid");

        let details = $(".approveDetails[data-learnermoduleid='" + learnerModuleID + "']").val();

        $.ajax({
            type: 'POST',
            url: 'eps-change-module-status.php',
            data: {
                moduleID: learnerModuleID,
                newStatus: 3,
                details: details
            },
            success: function(html) {
                $(button).parent().html("This unit has been approved.<br>" + details);
            }
        });
    });
</script>

<script>
    $(function() {
        $('.dropify').dropify();
    });
</script>