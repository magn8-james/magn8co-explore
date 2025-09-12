<?php
include 'load.php';
include 'inc/simple-table.php';
error_reporting(E_ALL);
// ini_set("display_errors", 1);

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$active = isset($_GET['active']) ? $_GET['active'] : 0;

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCohort']) 
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $capacity = isset($_POST['capacity']) ? addslashes($_POST['capacity']) : 0;
    $staffID = isset($_POST['staffID']) ? addslashes($_POST['staffID']) : 0;
    $updated = $scdb->query("UPDATE eps_course_cohorts SET name = '" . $name . "', capacity = '" . $capacity . "', staffID = '" . $staffID . "' WHERE ID = '" . $id . "';");
}

if ($cid != 0)
{
    $learners = $scdb->get_col("SELECT ID FROM learner_eps_courses WHERE courseID = '" . $cid . "' AND cohortID = '0' AND active = '" . $active . "';");
}
else
{
    $cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $id . "';");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createSession']) 
{
    $sessionTitle = isset($_POST['title']) ? addslashes($_POST['title']) : "";
    $type = isset($_POST['type']) ? addslashes($_POST['type']) : 0;
    $startTime = isset($_POST['start']) ? strtotime($_POST['start']) : 0;
    $length = isset($_POST['length']) ? addslashes($_POST['length']) : 0;
    $tutor = isset($_POST['tutor']) ? addslashes($_POST['tutor']) : 0;
    $description = isset($_POST['description']) ? addslashes($_POST['description']) : 0;
    
    $inserted = $scdb->insert("eps_cohort_sessions",
    [
        "title" => $sessionTitle,
        "cohortID" => $id,
        "type" => $type,
        "startTime" => $startTime,
        "length" => $length,
        "description" => $description,
        "tutor" => $tutor
    ]);

    $newSession = $scdb->getInsert_Id();

    $defaultNotifications = $scdb->get_results("SELECT * FROM eps_course_notifications WHERE courseID = '" . $cohort->courseID . "' AND active = '1';");
    foreach ($defaultNotifications as $notification)
    {
        $inserted = $scdb->insert("eps_session_notifications",
        [
            "sessionID" => $newSession,
            "days" => $notification->days,
            "message" => $notification->message
        ]);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editDeadlines']) 
{
    $task = isset($_POST['task']) ? addslashes($_POST['task']) : "";
    $newDeadline = isset($_POST['deadline']) ? strtotime($_POST['deadline']) : "";
    $newDeadlineType = isset($_POST['deadlineType']) ? addslashes($_POST['deadlineType']) : "";
    $newDeadlineTask = isset($_POST['deadlineTask']) ? addslashes($_POST['deadlineTask']) : 0;
    $newDeadlineModule = isset($_POST['deadlineModule']) ? addslashes($_POST['deadlineModule']) : 0;
    $newDeadlineSession = isset($_POST['deadlineSession']) ? addslashes($_POST['deadlineSession']) : 0;
    $newDeadlineModifier = isset($_POST['deadlineModifier']) ? addslashes($_POST['deadlineModifier']) : 0;
    $newDeadline = $newDeadline == "" ? "No Deadline" : $newDeadline;

    switch ($newDeadlineType) 
    {
        case 'Module':
            $newSubject = $newDeadlineModule;
            $newDeadline = 0;
            break;
        case 'Task':
            $newSubject = $newDeadlineTask;
            $newDeadline = 0;
            break;
        case 'Session':
            $newSubject = $newDeadlineSession;
            $newDeadline = 0;
            break;
        default:
            $newDeadlineModifier = 0;
            $newSubject = 0;
            break;
    }

    $updated = $scdb->query("UPDATE learner_tasks 
        SET 
            deadlineType = '" . $newDeadlineType . "', 
            deadlineSubjectID = '" . $newSubject . "', 
            deadlineModifier = '" . $newDeadlineModifier . "', 
            deadline = '" . $newDeadline . "'
        WHERE courseID = '" . $cohort->courseID . "'
        AND taskID = '" . $task . "'
        AND learnerCourseID IN (
            SELECT ID FROM learner_eps_courses 
            WHERE cohortID = '" . $cohort->ID . "'
        )
    ;");
}

function getSessionLength($i)
{
    $hours = floor($i / 4);
    $minutes = ($i % 4) * 15;

    $hourPlural = $hours != 1 ? "s" : "";
    $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
    $minuteText = $minutes > 0 ? " Minutes" : "";
    $hours = $hours != 0 ? $hours : "";
    $minutes = $minutes != 0 ? $minutes : "";

    return $hours . $hourText . $minutes . $minuteText;
}

$cohortName = isset($cohort) ? $cohort->name : "Unassigned Learners";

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
            <p class="loader__label">View Cohort</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $cohortName);
                    bread_button("View Registers", "view-eps-cohort-register.php?cid=" . $id, "fa-clipboard-list");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <?php
                            $table = new simpleTable("cohortLearners");
                            
                            $table->setHeaders(["Name", "Skills Coach", "Start Date", "Estimate End Date", "Criteria Progress", "Tools"]);

                            if ($aul == 25)
                            {
                                $table->setQuery("SELECT lec.*, '" . $id . "' AS cohortID
                                    FROM leads l
                                    LEFT JOIN learner_eps_courses lec ON lec.learnerID = l.ID
                                    LEFT JOIN eps_course_cohorts ch ON ch.ID = lec.cohortID
                                    WHERE ch.ID = '" . $cohort->ID . "'
                                    AND lec.staffID = '" . $auid . "'
                                ");
                            }
                            else if ($aul == 22)
                            {
                                $employerID = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");

                                $table->setQuery("SELECT lec.*
                                    FROM leads l
                                    LEFT JOIN learner_eps_courses lec ON lec.learnerID = l.ID
                                    LEFT JOIN eps_course_cohorts ch ON ch.ID = lec.cohortID
                                    WHERE ch.ID = '" . $cohort->ID . "'
                                    AND l.employerID = '" . $employerID . "'
                                ");
                            }
                            else
                            {
                                $table->setQuery("SELECT * FROM learner_eps_courses WHERE cohortID = '" . $id . "';");
                            }

                            $table->setSearchable();
                            $table->setFullSort();
                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSort(2, "ASC");
                            $table->setEmptyText("There are no learners that match your criteria");
                            $table->setLengthControlText("Learner");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);

                            $table->setMappings(function ($record) use ($scdb)
                            {
                                $learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS tutorName FROM leads WHERE ID = '" . $record->learnerID . "';");
                                $tutorName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS learnerName FROM admin_users WHERE userID = '" . $record->staffID . "';");

                                $criteriaMethod = $scdb->get_var("SELECT useModuleCriteria FROM eps_courses WHERE ID = '" . $record->courseID . "';");
                                if ($criteriaMethod == 0)
                                {
                                    $criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $record->courseID . "' AND learnerID = '" . $record->learnerID . "' AND status = '1';");
                                    $criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $record->courseID . "' AND learnerID = '" . $record->learnerID . "';");
                                }
                                else
                                {
                                    $criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) 
                                        FROM learner_criteria lc
                                        WHERE lc.courseID = '" . $record->courseID . "' 
                                        AND lc.learnerID = '" . $record->learnerID . "'
                                        AND 
                                        (
                                            lc.criteriaType = 0
                                            OR EXISTS
                                            (
                                                SELECT 1 
                                                FROM learner_modules lm
                                                WHERE lm.learnerCourseID = lc.learnerCourseID
                                                AND lm.moduleID = lc.moduleID
                                                AND lm.active = 1
                                            )
                                        )
                                        AND status = 1
                                    ;");

                                    $criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) 
                                        FROM learner_criteria lc
                                        WHERE lc.courseID = '" . $record->courseID . "' 
                                        AND lc.learnerID = '" . $record->learnerID . "'
                                        AND 
                                        (
                                            lc.criteriaType = 0
                                            OR EXISTS
                                            (
                                                SELECT 1 
                                                FROM learner_modules lm
                                                WHERE lm.learnerCourseID = lc.learnerCourseID
                                                AND lm.moduleID = lc.moduleID
                                                AND lm.active = 1
                                            )
                                        )
                                    ;");
                                }
                                
                                $metWidth = floor(($criteriaMetCount / $criteriaTotalCount) * 100);

                                $progress = "
                                    <div class='taskBar' title='" . (100 - $metWidth) . "% of Criteria Remaining.'>
                                        <div class='taskPercent' style='width: " . $metWidth . "%;' title='" . $metWidth . "% of Criteria Met.'></div>
                                    </div>
                                ";
                                
                                $eligibleClasses = $record->eligible == 1 ? "class='fas fa-check-square fa-lg' style='color: green;'" : "class='far fa-check-square fa-lg'";

                                $tools = "
                                    <a href='view-learner-criteria.php?cid=" . $record->ID . "'><i class='fas fa-list-ul fa-lg' style='color: green;'></i></a> |
                                    <a href='view-learner-modules.php?lcid=" . $record->ID . "&cid=" . $record->cohortID . "'><i class='fas fa-clipboard-list fa-lg' style='color: green;'></i></a> |
                                    <a href='toggle-eps-eligible.php?lcid=" . $record->ID . "&cid=" . $record->cohortID . "'><i " . $eligibleClasses . "></i></a> |
                                    <a href='remove-learner-from-eps-course.php?id=" . $record->learnerID . "&ccid=" . $record->courseID . "&lcid=" . $record->ID . "'><i class='fas fa-trash-alt fa-lg' style='color:red;'></i></a>
                                ";

                                $title = "<a href='view-learner-overview.php?cid=" . $record->ID . "&tab=course'><strong>" . $learnerName . "</strong></a>";

                                return [
                                    [$title, $tutorName, date("jS M Y", $record->start_date), date("jS M Y", $record->end_date), $progress, $tools],
                                    [$learnerName, $tutorName, $record->start_date, $record->end_date, $metWidth, 1]
                                ];
                            });

                            $table->buildTable();
                        ?>
                    </div>
                    <div class="col-4">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <?php
                                if (isset($cohort))
                                {
                                    if ($aul != 22)
                                    {
                            ?>
                                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Details</span></a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#deadlines" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Deadlines</span></a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#addSession" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Add Session</span></a></li>
                            <?php
                                    }
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#sessions" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Sessions</span></a></li>
                            <?php
                                }
                            ?>
                        </ul>
                        
                        <div class="tab-content mt-2">
                            <div class="tab-pane active" id="details" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Cohort Details</h4>
                                        <form method="POST">
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Cohort Name:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="name" class="form-control" placeholder="Cohort Name..." value="<?php echo $cohortName ?>" required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Capacity:</strong></div>
                                                <div class="col-8">
                                                    <input type="number" name="capacity" class="form-control" placeholder="Capacity..." value="<?php echo $cohort->capacity; ?>" min="1" max="100" required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>IQA Staff:</strong></div>
                                                <div class="col-8">
                                                    <select name="staffID" class="form-control">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php 
                                                            $allStaff = $scdb->get_results("SELECT * FROM admin_users WHERE active = 1;");
                                                            foreach ($allStaff as $staff) 
                                                            {
                                                        ?>
                                                                <option value="<?= $staff->userID; ?>" <?= $cohort->staffID == $staff->userID ? "selected" : null; ?>><?= $staff->firstName . " " . $staff->lastName; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Update Cohort:</strong></div>
                                                <div class="col-8">
                                                    <button type="submit" class="btn btn-block btn-info" name="updateCohort" value="updateCohort">Update</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="deadlines" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Modify All Learner Deadlines</h4>
                                        <form method="POST">
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Task:</strong></div>
                                                <div class="col-8">
                                                    <select name="task" class="form-control" id="deadlineChangeTask">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $tasks = $scdb->get_results("SELECT t.* FROM eps_tasks t LEFT JOIN module_tasks mt ON t.ID = mt.taskID LEFT JOIN eps_course_modules cm ON mt.moduleID = cm.moduleID WHERE cm.courseID = '" . $cohort->courseID . "';");
                                                            foreach ($tasks as $task)
                                                            {
                                                        ?>
                                                                <option value="<?= $task->ID; ?>"><?= $task->name; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Deadline Type:</strong></div>
                                                <div class="col-4">
                                                    <select name="deadlineType" id="deadlineType" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <option value="Custom">Custom</option>
                                                        <option value="Module">Module Reveal</option>
                                                        <option value="Task">Task Completion</option>
                                                        <option value="Session">Live Session</option>
                                                    </select>
                                                </div>
                                                <div class="col-4 deadlineTypes deadlineTypeCustom hidden">
                                                    <input type="date" name="deadline" id="deadline" class="form-control">
                                                </div>
                                                <div class="col-4 deadlineTypes deadlineTypeModule hidden">
                                                    <select name="deadlineModule" id="deadlineModule" class="form-control">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $options = $scdb->get_results("SELECT m.ID, m.moduleName FROM eps_course_modules cm LEFT JOIN eps_modules m ON cm.moduleID = m.ID WHERE cm.courseID = '" . $cohort->courseID . "';");
                                                            foreach ($options as $option)
                                                            {
                                                        ?>
                                                                <option value="<?= $option->ID; ?>"><?= $option->moduleName; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-4 deadlineTypes deadlineTypeTask hidden">
                                                    <select name="deadlineTask" id="deadlineTask" class="form-control">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            foreach ($tasks as $task)
                                                            {
                                                        ?>
                                                                <option value="<?= $task->ID; ?>"><?= $task->name; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-4 deadlineTypes deadlineTypeSession hidden">
                                                    <select name="deadlineSession" id="deadlineSession" class="form-control">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $options = $scdb->get_results("SELECT ID, title FROM eps_cohort_sessions WHERE cohortID = '" . $cohort->ID . "';");
                                                            foreach ($options as $option)
                                                            {
                                                        ?>
                                                                <option value="<?= $option->ID; ?>"><?= $option->title; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0 deadlineModifier hidden">
                                            <div class="row py-2 deadlineModifier hidden">
                                                <div class="col-4 d-flex align-items-center"><strong>Deadline Modifier:</strong></div>
                                                <div class="col-8">
                                                    <input type="number" name="deadlineModifier" id="deadlineModifier" class="form-control" placeholder="Days...">
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="d-flex mt-2">
                                                <button type="submit" class="btn btn-md btn-success mr-2" name="editDeadlines" value="editDeadlines">Update Deadline</button>
                                            </div>
                                            <script>
                                                $("#deadlineType").on("change", function ()
                                                {
                                                    deadlineTypeChanged();
                                                });

                                                $("#deadlineChangeTask").on("change", function ()
                                                {
                                                    let taskID = $(this).val();
                                                    $.ajax(
                                                    {
                                                        url: 'get-task-deadline-setup.php',
                                                        type: 'POST',
                                                        dataType: 'json',
                                                        data: 
                                                        {
                                                            cohortID: <?= $id; ?>,
                                                            taskID: taskID
                                                        },
                                                        success: function(response) 
                                                        {
                                                            console.log(response);
                                                            $("#deadlineType").val(response.type);
                                                            deadlineTypeChanged();

                                                            if (response.type == "Custom") $("#deadline").val(response.deadline);
                                                            if (response.type == "Task") $("#deadlineTask").val(response.subject);
                                                            if (response.type == "Module") $("#deadlineModule").val(response.subject);
                                                            if (response.type == "Session") $("#deadlineSession").val(response.subject);
                                                            $("#deadlineModifier").val(response.modifier);
                                                        }
                                                    });
                                                });

                                                function deadlineTypeChanged ()
                                                {
                                                    $(".deadlineTypes").addClass("hidden");
                                                    $(".deadlineType" + $("#deadlineType").val()).removeClass("hidden");

                                                    if ($("#deadlineType").val() == "Custom" || $("#deadlineType").val() == "")
                                                    {
                                                        $(".deadlineModifier").addClass("hidden");
                                                    }
                                                    else
                                                    {
                                                        $(".deadlineModifier").removeClass("hidden");
                                                    }
                                                }
                                            </script>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="sessions" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Sessions</h4>
                                        <hr class="my-0">
                                        <table id="sessionsTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Session</th>
                                                    <th>Type</th>
                                                    <th>Scheduled</th>
                                                    <th>Length</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sessions = $scdb->get_results("SELECT ID, title, type, startTime, length FROM eps_cohort_sessions WHERE cohortID = '" . $id . "' ORDER BY startTime DESC;");

                                                    foreach ($sessions as $key => $session) 
                                                    {
                                                        $sessionType = $scdb->get_var("SELECT name FROM eps_session_types WHERE ID = '" . $session->type . "';");
                                                ?>
                                                        <tr>
                                                            <?php 
                                                                if ($aul != 22)
                                                                {
                                                            ?>
                                                                    <td><a href="edit-eps-session-notifications.php?id=<?php echo $session->ID; ?>"><?php echo $session->title; ?></a></td>
                                                            <?php
                                                                }
                                                                else
                                                                {
                                                            ?>
                                                                    <td><?php echo $session->title; ?></td>
                                                            <?php
                                                                }
                                                            ?>
                                                            <td><?php echo $sessionType; ?></td>
                                                            <td data-sort="<?php echo $session->startTime; ?>"><?php echo date("jS M Y H:i", $session->startTime); ?></td>
                                                            <td data-sort="<?php echo $session->length; ?>"><?php echo getSessionLength($session->length); ?></td>
                                                            <td class="d-flex justify-content-center align-items-center">
                                                                <?php 
                                                                    $sessionRegisters = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE sessionID = '" . $session->ID . "';");
                                                                    if ($sessionRegisters == 0 && $aul != 22)
                                                                    {
                                                                ?>
                                                                        <i class="fas fa-trash fa-lg delSession" style="color: red; cursor: pointer;" id="session_<?php echo $session->ID; ?>"></i>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                        <script>
                                            $(".delSession").click(function ()
                                            {
                                                let session = $(this);
                                                let id = $(session).attr("id").split("_")[1];
                                                $.ajax(
                                                {
                                                    type: 'POST',
                                                    url: 'del-eps-session.php',
                                                    data: 
                                                    {
                                                        sessionID: id
                                                    },
                                                    success: function(data) 
                                                    {
                                                        $(session).parent().parent().remove();
                                                    }
                                                });
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="addSession" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Add Session</h4>
                                        <form method="POST">
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Title:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="title" class="form-control" placeholder="Session Title..." required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Type:</strong></div>
                                                <div class="col-8">
                                                    <select name="type" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $types = $scdb->get_results("SELECT * FROM eps_session_types WHERE active = 1;");
                                                            foreach ($types as $type) 
                                                            {
                                                        ?>
                                                                <option value="<?php echo $type->ID; ?>"><?php echo $type->name; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Start Time:</strong></div>
                                                <div class="col-8">
                                                    <input type="datetime-local" name="start" class="form-control" required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Length:</strong></div>
                                                <div class="col-8">
                                                    <select name="length" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            for ($i = 1; $i <= 32; $i++) 
                                                            {
                                                                $hours = floor($i / 4);
                                                                $minutes = ($i % 4) * 15;

                                                                $hourPlural = $hours != 1 ? "s" : "";
                                                                $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
                                                                $minuteText = $minutes > 0 ? " Minutes" : "";
                                                                $hours = $hours != 0 ? $hours : "";
                                                                $minutes = $minutes != 0 ? $minutes : "";
                                                        ?>
                                                                <option value="<?php echo $i; ?>"><?php echo $hours . $hourText . $minutes . $minuteText; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Description:</strong></div>
                                                <div class="col-8">
                                                    <textarea rows="3" class="form-control" name="description" placeholder="Session Description..."></textarea>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Tutor:</strong></div>
                                                <div class="col-8">
                                                    <select name="tutor" class="form-control">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $tutors = $scdb->get_results("SELECT au.userID, au.firstName, au.lastName
                                                                FROM admin_users au
                                                                WHERE au.userlevel = 1
                                                                OR au.userlevel = 21
                                                            ;");

                                                            foreach ($tutors as $tutor)
                                                            {
                                                                $tutorName = $tutor->firstName . " " . $tutor->lastName;
                                                        ?>
                                                                <option value="<?php echo $tutor->userID; ?>"><?php echo $tutorName; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Create Session:</strong></div>
                                                <div class="col-8">
                                                    <button type="submit" class="btn btn-block btn-info" name="createSession" value="createSession">Create</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>
        </div>

        <footer class="footer mt-5">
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
            $('#active_cohorts').DataTable(
            {
                "order": 
                [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "autoWidth": false
            });
        });
        
        $('#sessionsTable').DataTable(
        {
            "order": 
            [
                [2, 'desc']
            ],
            "displayLength": 10,
            "autoWidth": false
        });
    </script>
</body>

</html>