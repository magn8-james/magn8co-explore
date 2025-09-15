<?php
include 'load.php'; 
include 'send-notification-email.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $_GET['tid'] . "';");

if ($_GET['type'] == "0")
{
    $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
}
else
{
    $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
}

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" .  $learnerCourse->courseID . "';");

$statusString = "";
switch ($learnerTask->status)
{
    case "1":
        $statusString = "Ongoing";
        break;
    case "2":
        $statusString = "Submitted";
        break;
    case "3":
        $statusString = "Complete";
        break;
}

if ($auid == $learnerCourse->staffID)
{
    $deleted = $scdb->query("DELETE FROM notifications WHERE learnerID = '" . $learnerCourse->learnerID . "' AND taskID = '" . $_GET['tid'] . "' AND forLearner = 0;");
}

$sentMessage = false;
if ($_GET['chat'] == 1)
{
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendMessage'] == 'sendMessage')
{
    $body = isset($_POST['messageInput']) ? addslashes($_POST['messageInput']) : "";
    $secret = $aul == 6 ? 1 : 0;
    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => $body,
        "secret" => $secret,
        "timeSent" => time()
    ]);

    $for = $aul == 6 ? 0 : 1;
    $type = $aul == 6 ? 8 : 1;
    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => $type,
        "forLearner" => $for
    ]);
    if ($aul == 6)
    {
        sendIQANotificationEmail($learnerCourse->staffID, $learnerCourse->ID, $learnerTask->ID);
    }
    else
    {
        sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);
    }
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitHistoricWork'] == 'submitHistoricWork')
{
    if ($_FILES['submission']['size'] > 0)
    {
        $filePath = uploadFile($_FILES["submission"], "/learner_eps_work/");
        $filename = isset($_POST['filename']) ? addslashes($_POST['filename']) : "Document";
        $hours = isset($_POST['hours']) ? addslashes($_POST['hours']) : 0;

        $inserted = $scdb->insert('learner_messages',
        [
            "learnerTask" => $learnerTask->ID, 
            "senderID" => $auid, 
            "fromLearner" => "2",
            "type" => "2",
            "body" => "Uploaded Historical Work: " . $filename,
            "timeSent" => time()
        ]);

        $inserted = $scdb->insert('learner_eps_submissions',
        [
            "learnerTaskID" => $learnerTask->ID, 
            "name" => $filename,
            "filepath" => $filePath,
            "fromLearner" => "2",
            "hoursTaken" => $hours,
            "uploadedBy" => $auid, 
            "uploadedAt" => time(),
            "status" => 3
        ]);

        $updated = $scdb->query("UPDATE learner_tasks SET
            hoursTaken = '" . ($learnerTask->hoursTaken + $hours) . "'
            WHERE ID = '" . $learnerTask->ID . "';"
        );

		header("Location: view-learner-task.php?tid=" . $learnerTask->ID . "&cid=" . $learnerCourse->ID . "&type=" . $_GET['type'] . "&uploaded=true");
	} 
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['complete'] >= 1)
{
    $submission = $scdb->get_row("SELECT * FROM learner_eps_submissions WHERE ID = '" . $_POST['complete'] . "';");

    $updated = $scdb->query("UPDATE learner_eps_submissions SET
        status = '3',
        markedAt = '" . time() . "',
        markedBy = '" . $auid . "'
        WHERE ID = '" . $_POST['complete'] . "';"
    );

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Marked '" . $submission->name . "' as 'Complete'.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "2",
        "forLearner" => "1"
    ]);

    $length = $learnerTask->hoursTaken != 0 ? $learnerTask->hoursTaken : $submission->hoursTaken;

    $inserted = $scdb->insert("off_the_job_learner_answers",
    [
        "leadID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "dateOfTraining" => time(),
        "numberOfHours" => $learnerTask->hoursTaken,
        "typeOfTraining" => "Completed Submission",
        "evidenceStatus" => "Approved",
        "createDate" => date("Y-m-d H:i:s")
    ]);

    // sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);
    $sentMessage = true;

    //check for module completion
    $moduleTaskChecks = $scdb->get_var("SELECT COUNT(ID) FROM learner_tasks WHERE courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $learnerTask->moduleID . "' AND learnerID = '" . $learnerTask->learnerID . "' AND status != 3;");
    if ($moduleTaskChecks == 0)
    {
        $updated = $scdb->query("UPDATE learner_modules SET completed = '" . time() . "' WHERE courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $learnerTask->moduleID . "' AND learnerID = '" . $learnerTask->learnerID . "';");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['partial'] >= 1)
{
    $submission = $scdb->get_row("SELECT * FROM learner_eps_submissions WHERE ID = '" . $_POST['partial'] . "';");

    $updated = $scdb->query("UPDATE learner_eps_submissions SET
        status = '4',
        markedAt = '" . time() . "',
        markedBy = '" . $auid . "'
        WHERE ID = '" . $_POST['partial'] . "';"
    );

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Marked task as 'Partially Complete'.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "3",
        "forLearner" => "1"
    ]);
    sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['rejected'] >= 1)
{
    $submission = $scdb->get_row("SELECT * FROM learner_eps_submissions WHERE ID = '" . $_POST['rejected'] . "';");

    $updated = $scdb->query("UPDATE learner_eps_submissions SET
        status = '5',
        markedAt = '" . time() . "',
        markedBy = '" . $auid . "'
        WHERE ID = '" . $_POST['rejected'] . "';"
    );

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Marked task as 'Work Required'.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "4",
        "forLearner" => "1"
    ]);
    sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['markComplete'] == "markComplete")
{
    $taskID = $scdb->get_row("SELECT learnerTask FROM learner_messages WHERE ID = '" . $_POST['complete'] . "';")->learnerTask;

    $updated = $scdb->query("UPDATE learner_messages SET
        status = '3'
        WHERE learnerTask = '" . $learnerTask->ID . "' AND type = '2';"
    );

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Marked task as 'Complete'.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "2",
        "forLearner" => "1"
    ]);
    sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCriteria'] == "updateCriteria")
{
    $criteria = isset($_POST['criteriaStatuses']) ? $_POST['criteriaStatuses'] : [];

    $criteriaTasks = $scdb->get_results("SELECT t.ID, t.criteriaID, t.status, c.title, c.demonstrations FROM learner_eps_criteria_tasks t LEFT JOIN eps_course_criteria c ON t.criteriaID = c.ID WHERE t.learnerTaskID = '" . $learnerTask->ID . "';");

    foreach ($criteriaTasks as $criterion)
    {
        $learnerCriteria = $scdb->get_var("SELECT ID FROM learner_criteria WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND criteriaID = '" . $criterion->criteriaID . "';");
        $completed = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_criteria_tasks t WHERE t.learnerID = '" . $learnerTask->learnerID . "'AND t.criteriaID = '" . $criterion->criteriaID . "' AND status = 1;");

        if (in_array($criterion->ID, $criteria) && $criterion->status == 0)
        {
            $updated = $scdb->query("UPDATE learner_eps_criteria_tasks SET status = 1 WHERE ID = '" . $criterion->ID . "';");
            if ($completed + 1 >= $criterion->demonstrations)
            {
                $updated = $scdb->query("UPDATE learner_criteria SET status = 1 WHERE ID = '" . $learnerCriteria . "';");
            }
        }
        else if (!in_array($criterion->ID, $criteria) && $criterion->status == 1)
        {
            $updated = $scdb->query("UPDATE learner_eps_criteria_tasks SET status = 0 WHERE ID = '" . $criterion->ID . "';");
            if ($completed - 1 < $criterion->demonstrations)
            {
                $updated = $scdb->query("UPDATE learner_criteria SET status = 0 WHERE ID = '" . $learnerCriteria . "';");
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['makeBooking'] == "makeBooking")
{
    $time = strtotime($_POST['meetingDate']) + strtotime($_POST['meetingTime']) - strtotime("today midnight");
    $inserted = $scdb->insert("learner_task_bookings",
    [
        "taskID" => $learnerTask->ID,
        "fromLearner" => 2,
        "type" => $_POST['meetingType'],
        "time" => $time,
        "status" => 0
    ]);

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Scheduled a meeting.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "5",
        "forLearner" => "1"
    ]);
    sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);

    $updated = $scdb->query("UPDATE learner_tasks SET
        status = '2',
        hoursTaken = '" . $task->time . "'
        WHERE ID = '" . $_GET['tid'] . "';"
    );
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['cancelBooking'] == "cancelBooking")
{
    $reason = isset($_POST['reason']) ? addslashes($_POST['reason']) : "";
    $updated = $scdb->query("UPDATE learner_task_bookings SET
        status = '2',
        cancelReason = '" . $reason . "'
        WHERE ID = '" . $_POST['ltbID'] . "';"
    );

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Cancelled a meeting.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "6",
        "forLearner" => "1"
    ]);
    sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);

    $updated = $scdb->query("UPDATE learner_tasks SET
        status = '1',
        hoursTaken = '" . $task->time . "'
        WHERE ID = '" . $_GET['tid'] . "';"
    );
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['confirmBooking'] == "confirmBooking")
{
    $updated = $scdb->query("UPDATE learner_task_bookings SET
        status = '1'
        WHERE ID = '" . $_POST['ltbID'] . "';"
    );

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 2,
        "senderID" => $auid,
        "body" => "Confirmed a meeting.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "7",
        "forLearner" => "1"
    ]);
    sendLearnerNotificationEmail($learnerCourse->learnerID, $learnerCourse->ID);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateDetails'] == "updateDetails")
{
    $newStatus = isset($_POST['taskStatus']) ? addslashes($_POST['taskStatus']) : "";
    $newDeadline = isset($_POST['taskDeadline']) ? strtotime($_POST['taskDeadline']) : "";
    $newDeadlineType = isset($_POST['taskDeadlineType']) ? addslashes($_POST['taskDeadlineType']) : "";
    $newDeadlineTask = isset($_POST['taskDeadlineTask']) ? addslashes($_POST['taskDeadlineTask']) : 0;
    $newDeadlineModule = isset($_POST['taskDeadlineModule']) ? addslashes($_POST['taskDeadlineModule']) : 0;
    $newDeadlineSession = isset($_POST['taskDeadlineSession']) ? addslashes($_POST['taskDeadlineSession']) : 0;
    $newDeadlineModifier = isset($_POST['taskDeadlineModifier']) ? addslashes($_POST['taskDeadlineModifier']) : 0;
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
            deadline = '" . $newDeadline . "', 
            status = '" . $newStatus . "' 
        WHERE ID = '" . $learnerTask->ID . "'
    ;");

    if ($newStatus == 3)
    {
        $updated = $scdb->query("UPDATE learner_tasks SET completedAt = '" . time() . "' WHERE ID = '" . $learnerTask->ID . "';");
        //check for module completion
        $moduleCheck = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $learnerTask->ID . "';");
        $moduleTaskChecks = $scdb->get_var("SELECT COUNT(lt.ID) 
            FROM learner_tasks lt
            LEFT JOIN eps_knowledge_checks c ON lt.taskID = c.taskID
            WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' 
            AND lt.moduleID = '" . $moduleCheck->moduleID . "'
            AND (
                lt.status != 3
                OR (
                    SELECT COUNT(*) 
                    FROM learner_eps_knowledge_answers a
                    WHERE a.learnerID = '" . $learnerCourse->learnerID . "' 
                    AND a.questionID IN (
                        SELECT q.ID FROM eps_knowledge_questions q WHERE q.checkID = c.ID
                    )
                ) < c.minScore
            )
        ;");

        if ($moduleTaskChecks == 0)
        {
            $module = $scdb->query("SELECT * FROM learner_modules WHERE courseID = '" . $moduleCheck->courseID . "' AND moduleID = '" . $moduleCheck->moduleID . "' AND learnerID = '" . $moduleCheck->learnerID . "';");
            $updated = $scdb->query("UPDATE learner_modules SET completed = '" . time() . "' WHERE ID = '" . $module->ID . "';");
            $nextModule = $scdb->get_results("SELECT * FROM learner_modules WHERE prerequisite = '" . $module->ID . "';");
            foreach ($nextModules as $key => $nextModule)
            {
                $taskUpdates = $scdb->get_results("SELECT * FROM learner_tasks WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND moduleID = '" . $nextModule->moduleID . "';");
                foreach ($taskUpdates as $taskUpdate)
                {
                    $deadline = $scdb->get_row("SELECT deadline FROM module_tasks WHERE moduleID = '" . $nextModule->moduleID . "' AND taskID = '" . $taskUpdate->taskID . "';");
                    $updated = $scdb->query("UPDATE learner_tasks SET deadline = '" . (($deadline * 86400) + time()) . "' WHERE ID = '" . $taskUpdate->ID . "';");
                }
            }
        }
    }
}

$learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $_GET['tid'] . "';");

if ($_GET['type'] == "0")
{
    $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
}
else
{
    $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
}

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" .  $learnerCourse->courseID . "';");

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
	<link href="dist/css/pages/float-chart.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
	<link rel="stylesheet" href="dist/css/pages/index.css" />
	<script type="text/javascript" src="dist/js/pages/highlight.pack.js"></script>
    <script>hljs.initHighlightingOnLoad();</script>	
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
    <link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
    <link rel="stylesheet" href="/dist/css/dropify.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="dist/css/custom.css" rel="stylesheet" type="text/css"/>

<!-- END OF PAGE HEAD FILES -->
<?php 
    get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php 
            get_topbar();
            get_leftbar(); 
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Learner Task");
                    close_breadcrumbs();
                ?>

				<div class="row mt-2">
                    <div class="col-4">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Details</span></a></li>
                            <?php
                                if (in_array($task->type, [1, 3, 6, 8]))
                                {
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#submissions" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Submissions</span></a></li>
                            <?php
                                }
                                else if (in_array($task->type, [2]))
                                {
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#content" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Content</span></a></li>
                            <?php
                                }
                                else if (in_array($task->type, [4, 5]))
                                {
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#booking" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Booking</span></a></li>
                            <?php
                                }
                                else if (in_array($task->type, [9]))
                                {
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#questionnaire" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Questionnaire</span></a></li>
                            <?php
                                }
                            ?>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#materials" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Materials</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#criteria" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Criteria</span></a></li>
                        </ul>

                        <div class="tab-content mt-2">
                            <!-- DETAILS -->
                            <div class="tab-pane active" id="details" role="tabpanel">
                                <form method="POST" class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title d-flex justify-content-between"><div>Task Details</div></h4>
                                        <hr class="mt-2 mb-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Task Name:</strong></div>
                                            <div class="col-8 text-right"><?= $task->name; ?></div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Estimated Time:</strong></div>
                                            <div class="col-8 text-right"><?= $task->time; ?> Hours</div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Time Spent:</strong></div>
                                            <div class="col-8 text-right"><?= $learnerTask->hoursTaken; ?> Hours</div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Task Status:</strong></div>
                                            <div class="col-8 text-right">
                                                <select name="taskStatus" class="form-control">
                                                    <option value="1" <?= $learnerTask->status == 1 ? "selected" : null; ?>>Pending</option>
                                                    <option value="2" <?= $learnerTask->status == 2 ? "selected" : null; ?>>Referred back</option>
                                                    <option value="3" <?= $learnerTask->status == 3 ? "selected" : null; ?>>Complete</option>
                                                </select>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Task Deadline:</strong></div>
                                            <div class="col-4">
                                                <select name="taskDeadlineType" id="taskDeadlineType" class="form-control">
                                                    <option value="Custom" <?= $learnerTask->deadlineType == "Custom" ? "selected" : null; ?>>Custom</option>
                                                    <option value="Module" <?= $learnerTask->deadlineType == "Module" ? "selected" : null; ?>>Module Reveal</option>
                                                    <option value="Task" <?= $learnerTask->deadlineType == "Task" ? "selected" : null; ?>>Task Completion</option>
                                                    <option value="Session" <?= $learnerTask->deadlineType == "Session" ? "selected" : null; ?>>Live Session</option>
                                                </select>
                                            </div>
                                            <div class="col-4 taskDeadlineTypes taskDeadlineTypeCustom <?= $learnerTask->deadlineType != "Custom" ? "hidden" : null; ?>">
                                                <input type="date" name="taskDeadline" class="form-control" value="<?= $learnerTask->deadline != 0 ? date("Y-m-d", $learnerTask->deadline) : null; ?>">
                                            </div>
                                            <div class="col-4 taskDeadlineTypes taskDeadlineTypeModule <?= $learnerTask->deadlineType != "Module" ? "hidden" : null; ?>">
                                                <select name="taskDeadlineModule" class="form-control">
                                                    <?php
                                                        $options = $scdb->get_results("SELECT m.ID, m.moduleName FROM eps_course_modules cm LEFT JOIN eps_modules m ON cm.moduleID = m.ID WHERE cm.courseID = '" . $learnerCourse->courseID . "';");
                                                        foreach ($options as $option)
                                                        {
                                                    ?>
                                                            <option value="<?= $option->ID; ?>" <?= $learnerTask->deadlineType == "Module" && $learnerTask->deadlineSubjectID == $option->ID ? "selected" : null; ?>><?= $option->moduleName; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-4 taskDeadlineTypes taskDeadlineTypeTask <?= $learnerTask->deadlineType != "Task" ? "hidden" : null; ?>">
                                                <select name="taskDeadlineTask" class="form-control">
                                                    <?php
                                                        $options = $scdb->get_results("SELECT lt.ID, t.name FROM learner_tasks lt LEFT JOIN eps_tasks t ON lt.taskID = t.ID WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "';");
                                                        foreach ($options as $option)
                                                        {
                                                    ?>
                                                            <option value="<?= $option->ID; ?>" <?= $learnerTask->deadlineType == "Task" && $learnerTask->deadlineSubjectID == $option->ID ? "selected" : null; ?>><?= $option->name; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-4 taskDeadlineTypes taskDeadlineTypeSession <?= $learnerTask->deadlineType != "Session" ? "hidden" : null; ?>">
                                                <select name="taskDeadlineSession" class="form-control">
                                                    <?php
                                                        $options = $scdb->get_results("SELECT ID, title FROM eps_cohort_sessions WHERE cohortID = '" . $learnerCourse->cohortID . "';");
                                                        foreach ($options as $option)
                                                        {
                                                    ?>
                                                            <option value="<?= $option->ID; ?>" <?= $learnerTask->deadlineType == "Session" && $learnerTask->deadlineSubjectID == $option->ID ? "selected" : null; ?>><?= $option->title; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <hr class="my-0 taskDeadlineModifier <?= $learnerTask->deadlineType == "Custom" ? "hidden" : null; ?>">
                                        <div class="row py-2 taskDeadlineModifier <?= $learnerTask->deadlineType == "Custom" ? "hidden" : null; ?>">
                                            <div class="col-4 d-flex align-items-center"><strong>Deadline Modifier:</strong></div>
                                            <div class="col-8">
                                                <input type="number" name="taskDeadlineModifier" class="form-control" placeholder="Days..." value="<?= $learnerTask->deadlineModifier; ?>">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Update:</strong></div>
                                            <div class="col-8 text-right">
                                                <button type="submit" class="btn btn-block btn-success" name="updateDetails" value="updateDetails">Update Details</button>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <script>
                                            $("#taskDeadlineType").on("change", function ()
                                            {
                                                $(".taskDeadlineTypes").addClass("hidden");
                                                $(".taskDeadlineType" + $(this).val()).removeClass("hidden");

                                                if ($(this).val() == "Custom")
                                                {
                                                    $(".taskDeadlineModifier").addClass("hidden");
                                                }
                                                else
                                                {
                                                    $(".taskDeadlineModifier").removeClass("hidden");
                                                }
                                            });
                                        </script>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Submissions -->
                            <div class="tab-pane" id="submissions" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" enctype="multipart/form-data">
                                            <h4 class="card-title section_title">Upload Historic Work</h4>
                                            <?php
                                                if (isset($_GET['uploaded']))
                                                {
                                            ?>
                                                    <div class="my-1" style="width: 100%; height: 35px; display: flex; align-items: center; justify-content: center; color: white; border-radius: 5px; background-color: #44AA44;"><strong>Uploaded Successfully</strong></div>
                                            <?php
                                                }
                                            ?>
                                            <input type="file" name="submission" class="form-control dropify">
                                            <hr class="mt-2 mb-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>File Name:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="filename" class="form-control" placeholder="File Name" required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Hours on task:</strong></div>
                                                <div class="col-8">
                                                    <input type="number" name="hours" class="form-control" min="0" max="100" placeholder="0 Hours" required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <button type="submit" name="submitHistoricWork" value="submitHistoricWork" class="btn btn-md btn-info mt-2">Upload Work</button>
                                        </form>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Submissions</h4>
                                        <hr class="mt-2 mb-0">
                                        <?php
                                            $submissions = $scdb->get_results("SELECT * FROM learner_eps_submissions WHERE learnerTaskID = '" . $learnerTask->ID . "';");
                                            foreach ($submissions as $key => $submission)
                                            {
                                                switch ($submission->status) 
                                                {
                                                    case 1:
                                                    case 2:
                                                        $status = "<div class='moduleStatus submitted ml-3 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;' title='Submitted'><i class='fas fa-paper-plane'></i></div>";
                                                        break;
                                                    case 3:
                                                        $status = "<div class='moduleStatus complete ml-3 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;' title='Complete'><i class='fas fa-check'></i></div>";
                                                        break;
                                                    case 4:
                                                        $status = "<div class='moduleStatus ml-3 partial d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;' title='Partially Complete'><i class='fas fa-check'></i></div>";
                                                        break;
                                                    case 5:
                                                        $status = "<div class='moduleStatus rejected ml-3 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;' title='Rejected'><i class='fas fa-times'></i></div>";
                                                        break;
                                                }
                                        ?>
                                                <div class="d-flex align-items-center py-2 openSubmission" data-submissionid="<?= $submission->ID; ?>">
                                                    <strong class="col-6" style="font-size: 17px;"><?= $submission->name; ?></strong>
                                                    <div class="col-6 d-flex align-items-center justify-content-end">
                                                        <span><?= date("jS M Y", $submission->uploadedAt); ?></span>
                                                        <?= $status; ?>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }

                                            if (!is_array($submissions))
                                            {
                                        ?>
                                                <hr class="mt-2 mb-0">
                                                <div class="row py-2">
                                                    <div class="col-12 text-center">This task has no submissions at the moment.</div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Videos -->
                            <div class="tab-pane" id="content" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Video</h4>
                                        <?php
                                            if ($task->videoType == "1")
                                            {
                                        ?>
                                                <iframe src="https://www.youtube.com/embed/<?php echo $task->vimeoID; ?>" style="width: 100%; aspect-ratio: 16/9;" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                                        <?php
                                            }
                                            else if ($task->videoType == "2")
                                            {
                                        ?>
                                                <iframe src="https://player.vimeo.com/video/<?php echo $task->vimeoID; ?>?quality=720p" style="width: 100%; aspect-ratio: 16/9;" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                                        <?php
                                            }
                                        ?>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <strong>Watched Video:</strong>
                                            <?php
                                                if ($learnerTask->status == 3)
                                                {
                                            ?>
                                                    <div class="moduleStatus complete"><i class='fas fa-check'></i></div>
                                            <?php
                                                }
                                                else if ($learnerTask->status == 2)
                                                {
                                            ?>
                                                    <div class="moduleStatus submitted"><i class='fas fa-paper-plane'></i></div>
                                            <?php
                                                }
                                                else if ($learnerTask->status == 1)
                                                {
                                            ?>
                                                    <div class="moduleStatus"><i class='fas fa-clock'></i></div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Booking -->
                            <div class="tab-pane" id="booking" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <?php 
                                            $isBooked = $scdb->get_var("SELECT COUNT(ID) FROM learner_task_bookings WHERE taskID = '" . $learnerTask->ID . "';");
                                        ?>
                                        
                                        <div class="<?php echo $isBooked == 0 ? null : "hidden"; ?>" id="newForm">
                                            <h4 class="card-title section_title">Schedule <?php echo $task->type == "4" ? "Observation" : "Discussion"; ?></h4>
                                            <form method="post">
                                                <div class="form-group row mb-0">
                                                    <div class="col-sm-6">
                                                        <label for="meetingType" class="col-sm-12 control-label mb-0">Type</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                            <select name="meetingType" class="form-control" required>
                                                                <option value="" selected>--- Please Select ---</option>
                                                                <option value="1">Face to Face</option>
                                                                <option value="2">Virtual</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-0 mt-2">
                                                    <div class="col-sm-6">
                                                        <label for="meetingDate" class="col-sm-12 control-label mb-0">Date</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                            <input type="date" name="meetingDate" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label for="meetingTime" class="col-sm-12 control-label mb-0">Time</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                            <input type="time" name="meetingTime" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="submit" name="makeBooking" value="makeBooking" class="btn btn-md btn-info mt-3">Book <?php echo $task->type == "4" ? "Observation" : "Discussion"; ?></button>
                                            </form>
                                        </div>
                                        <div class="<?php echo $isBooked == 0 ? "hidden" : null; ?>" id="existing">
                                            <h4 class="card-title section_title"><?php echo $task->type == "4" ? "Observation" : "Discussion"; ?> Details</h4>
                                            <?php
                                                $cancelCheck = true;
                                                $bookings = $scdb->get_results("SELECT * FROM learner_task_bookings WHERE taskID = '" . $learnerTask->ID . "';");
                                                foreach ($bookings as $key => $booking)
                                                {
                                                    if ($key > 0)
                                                    {
                                                        ?>
                                                            <hr>
                                                        <?php
                                                    }

                                                    if ($booking->status != 2)
                                                    {
                                                        $cancelCheck = false;
                                                    }

                                                    switch ($booking->status)
                                                    {
                                                        case "0":
                                                            $bookingStatus = "Waiting for confirmation";
                                                            break;
                                                        case "1":
                                                            $bookingStatus = "Confirmed.";
                                                            break;
                                                        case "2":
                                                            $bookingStatus = "Cancelled";
                                                            break;
                                                        case "3":
                                                            $bookingStatus = "Completed";
                                                            break;
                                                    }
                                            ?>
                                                    <h5><strong><?php echo $booking->type == "1" ? "Face to Face" : "Virtual"; ?></strong> | <?php echo date("jS F \a\\t H:i", $booking->time); ?></h5>
                                                    <p class="mb-1"><strong>Status: </strong> <?php echo $bookingStatus; ?></p>
                                                    <?php
                                                        if ($booking->fromLearner == 1 && $booking->status == 0)
                                                        {
                                                    ?>
                                                            <form method="post">
                                                                <input type="text" name="ltbID" value="<?php echo $booking->ID; ?>" class="hidden" hidden>
                                                                <button type="submit" name="confirmBooking" value="confirmBooking" class="btn btn-md btn-info mb-2">Confirm Booking</button>
                                                            </form>
                                                    <?php
                                                        }

                                                        if ($booking->status == 1)
                                                        {
                                                    ?>
                                                            <a href="submit-observation.php?tid=<?php echo $_GET['tid']; ?>&tbid=<?php echo $booking->ID; ?>">
                                                                <button type="button" class="btn btn-md btn-info">Submit Observation</button>
                                                            </a>
                                                    <?php
                                                        }

                                                        if ($booking->status < 2)
                                                        {
                                                    ?>
                                                            <button type="button" id="showCancel" class="btn btn-md btn-info">Cancel Booking</button>
                                                            <form method="post" id="cancelForm" class="hidden">
                                                                <div class="form-group row">
                                                                    <div class="col-sm-12">
                                                                        <label for="reason" class="col-sm-12 control-label">Reason for cancellation</label>
                                                                        <div class="input-group">
                                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                                            <textarea name="reason" rows="3" class="form-control" placeholder="Reason for cancellation..."></textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <input type="text" name="ltbID" value="<?php echo $booking->ID; ?>" class="hidden" hidden>
                                                                <button type="submit" name="cancelBooking" value="cancelBooking" class="btn btn-md btn-info">Cancel Booking</button>
                                                            </form>
                                                            <script>
                                                                $("#showCancel").click(function ()
                                                                {
                                                                    $("#showCancel").addClass("hidden");
                                                                    $("#cancelForm").removeClass("hidden");
                                                                });
                                                            </script>
                                                    <?php
                                                        }
                                                        else if ($booking->status == 2)
                                                        {
                                                    ?>
                                                            <p><strong>Reason: </strong><?php echo $booking->cancelReason; ?></p>
                                                    <?php
                                                        }
                                                    ?>
                                            <?php
                                                }
                                            ?>
                                            <button type="button" id="showNew" class="btn btn-md btn-info <?php echo $cancelCheck ? null : "hidden"; ?>">Book <?php echo $task->type == "4" ? "Observation" : "Discussion"; ?></button>
                                        </div>
                                        <script>
                                            $("#showNew").click(function ()
                                            {
                                                $("#existing").addClass("hidden");
                                                $("#newForm").removeClass("hidden");
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Questionnaire -->
                            <div class="tab-pane" id="questionnaire" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Questionnaire</h4>
                                        <hr class="mt-2 mb-0">
                                        <?php
                                            $attempts = $scdb->get_results("SELECT * FROM learner_eps_questionnaire_attempts WHERE learnerTaskID = '" . $learnerTask->ID . "' ORDER BY ID ASC;");

                                            foreach ($attempts as $key => $attempt) 
                                            {
                                        ?>
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Attempt <?= $key + 1; ?>:</strong></div>
                                                    <div class="col-4 d-flex align-items-center justify-content-center">
                                                        <?php
                                                            $answers = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_task_questionnaire_answers WHERE questionnaireID = '" . $attempt->ID . "';");

                                                            if ($attempt->status == 1)
                                                            {
                                                                $remaining = $scdb->get_var("SELECT * FROM eps_task_questions WHERE taskID = '" . $learnerTask->taskID . "' AND active = 1;");
                                                                echo ($remaining - $answers) . " Questions Remaining";
                                                            }
                                                            else
                                                            {
                                                                $correct = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_task_questionnaire_answers WHERE questionnaireID = '" . $attempt->ID . "' AND mark = 1;");
                                                                echo $correct . " / " . $answers;
                                                            }
                                                        ?>
                                                    </div>
                                                    <div class="col-4">
                                                        <?php
                                                            if ($attempt->status == 1)
                                                            {
                                                        ?>
                                                                <a href="take-eps-learner-task-questionnaire.php?tid=<?= $learnerTask->ID; ?>&qid=<?= $attempt->ID; ?>"><button type="button" class="btn btn-block btn-success">Continue</button></a>
                                                        <?php
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <a href="view-eps-learner-task-questionnaire.php?tid=<?= $learnerTask->ID; ?>&qid=<?= $attempt->ID; ?>"><button type="button" class="btn btn-block btn-info">Results</button></a>
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }

                                            if (!is_array($attempts))
                                            {
                                        ?>
                                                <div class="py-2 text-center">This questionnaire has not been completed.</div>
                                                <hr class="my-0">
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Materials -->
                            <div class="tab-pane" id="materials" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Task Materials</h4>
                                        <?php 
                                            $materials = $scdb->get_results("SELECT * FROM task_materials WHERE taskID = '" . $learnerTask->taskID . "';");
                                            if (count($materials) >= 1)
                                            {
                                                
                                                foreach ($materials as $material)
                                                {
                                        ?>
                                                    <a href="uploaded_docs/<?php echo $material->path; ?>" target="_blank">
                                                        <div class="notification d-flex justify-content-between mt-2">
                                                            <div class="moduleTitle"><?php echo $material->name; ?></div>
                                                        </div>
                                                    </a>
                                        <?php
                                                }
                                            }
                                            else
                                            {
                                        ?>
                                                <p>This task has no learning materials attached.</p>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Criteria -->
                            <div class="tab-pane" id="criteria" role="tabpanel">
                                <form method="POST" class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Criteria</h4>
                                        <hr class="mt-2 mb-0">
                                        <?php
                                            // $criteria = $scdb->get_results("SELECT c.ID, c.title FROM eps_course_criteria_tasks t LEFT JOIN eps_course_criteria c ON t.criteriaID = c.ID WHERE t.taskID = '" . $learnerTask->taskID . "';");
                                            $criteria = $scdb->get_results("SELECT t.ID, t.status, c.title FROM learner_eps_criteria_tasks t LEFT JOIN eps_course_criteria c ON t.criteriaID = c.ID WHERE t.learnerTaskID = '" . $learnerTask->ID . "';");
                                            foreach ($criteria as $key => $criterion)
                                            {
                                        ?>
                                                <div class="row py-2">
                                                    <div class="col-10 d-flex align-items-center"><?= $criterion->title; ?></div>
                                                    <div class="col-2 switchContainer">
                                                        <label class="switch mb-0">
                                                            <input type="checkbox" name="criteriaStatuses[]" value="<?= $criterion->ID; ?>" <?php echo $criterion->status == 1 ? "checked" : null ?>>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }

                                            if (!is_array($criteria))
                                            {
                                        ?>
                                                <div class="row py-2">
                                                    <div class="col-12 text-center">This task has no related criteria.</div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }
                                            else
                                            {
                                        ?>
                                                <button type="submit" name="updateCriteria" value="updateCriteria" class="btn btn-md btn-success mt-2">Update Criteria</button>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-8">
                        <ul class="nav nav-tabs customtab" role="tablist" id="mainTab">
                            <li class="nav-item"><a class="nav-link <?= !$sentMessage ? "active" : null; ?>" data-toggle="tab" href="#description" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Description</span></a></li>
                            <li class="nav-item"><a class="nav-link <?= $sentMessage ? "active" : null; ?>" data-toggle="tab" href="#chat" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Chat</span></a></li>
                        </ul>

                        <div class="tab-content mt-2">
                            <!-- Description -->
                            <div class="tab-pane <?= !$sentMessage ? "active" : null; ?>" id="description" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Task Description</h4>
                                        <textarea name="taskDescription" id="taskDescription"><?= $task->taskDescription; ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Chat -->
                            <div class="tab-pane <?= $sentMessage ? "active" : null; ?>" id="chat" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Chat</h4>
                                        <div class="messageArea">
                                            <?php
                                                $messages = $scdb->get_results("SELECT * FROM learner_messages WHERE learnerTask = '" . $learnerTask->ID . "' ORDER BY ID DESC;");
                                                foreach ($messages as $message)
                                                {
                                                    $datetime = gmdate("jS F H:i", $message->timeSent);
                                                    if ($message->fromLearner == 1)
                                                    {
                                                        $learnerName = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");
                                                        $senderName = $learnerName->firstName . " " . $learnerName->lastName;
                                                    }
                                                    else
                                                    {
                                                        $staffName = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $message->senderID . "';");
                                                        $senderName = $staffName->firstName . " " . $staffName->lastName;
                                                    }
                                            ?>
                                                    <div class="messageRow">
                                                        <div class="message <?php echo $message->fromLearner == "1" ? null : "outbound"; ?> <?php echo $message->secret == "1" ? "secretMessage" : null; ?>">
                                                            <div class="messageTitle"><?php echo $message->secret == "1" ? "IQA | " . $senderName : $senderName; ?></div>
                                                            <div class="messageBody"><?php echo stripslashes(stripslashes($message->body)); ?></div>
                                                            <div class="messageDate"><?php echo $datetime; ?></div>
                                                        </div>
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                        
                                        <form class="row messageActionBar" method="post">
                                            <textarea class="messageInput" name="messageInput" placeholder="Send Message..." autofocus="autofocus"></textarea>
                                            <button type="submit" name="sendMessage" value="sendMessage" class="btn btn-info btn-lg waves-effect waves-light messageSend"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
        </div>

        <style>
            .openSubmission:hover
            {
                cursor: pointer;
                background-color: #EEEEEE;
            }
        </style>

        <script>
            $(document).on("click", ".openSubmission", function ()
            {
                let submissionID = $(this).attr("data-submissionid");

                $.ajax(
                {
                    type: 'POST',
                    url: 'get-eps-submission.php',
                    dataType: 'json',
                    data: 
                    {
                        submissionID: submissionID
                    },
                    success: function(response) 
                    {
                        Swal.fire(
                        {
                            title: 'View Submission',
                            html: `
                                <div class="row py-2">
                                    <div class="col-6 d-flex mb-0"><strong>Submission:</strong></div>
                                    <div class="col-6 text-right">${response.name}</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex"><strong>View Document:</strong></div>
                                    <div class="col-6 text-right">
                                        <a href="${response.filepath}" target="_blank"><i class="fas fa-lg fa-search"></i></a>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex"><strong>Current Mark:</strong></div>
                                    <div class="col-6 d-flex justify-content-end">
                                        ${response.mark}
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex"><strong>Submitted By:</strong></div>
                                    <div class="col-6 text-right">
                                        ${response.submittedName} (${response.submittedType})
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex"><strong>Submitted At:</strong></div>
                                    <div class="col-6 text-right">
                                        ${response.submittedAt}
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Feedback:</strong></div>
                                    <div class="col-6 text-right">
                                        <textarea name="feedbackText" class="form-control" rows="4" placeholder="Feedback Details...">${response.feedback}</textarea>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex align-items-center"><strong>Feedback Document:</strong></div>
                                    <div class="col-6 text-right">
                                        ${response.feedbackDocument}
                                    </div>
                                </div>
                                <hr class="my-0">
                                <input type="hidden" name="submissionId" value="${submissionID}">
                            `,
                            width: '50%',
                            showCloseButton: true,
                            confirmButtonText: 'Submit Feedback',
                            showCancelButton: true,
                            focusConfirm: false,
                            customClass: 
                            {
                                popup: 'swal2-custom-iframe'
                            },
                            preConfirm: () => 
                            {
                                const formData = new FormData();
                                formData.append('feedbackText', $('.swal2-container textarea[name="feedbackText"]').val());
                                formData.append('mark', $('#submissionMark').val());
                                formData.append('submissionID', submissionID);

                                const fileInput = $('.swal2-container input[type="file"]')[0];
                                if (fileInput && fileInput.files.length > 0) 
                                {
                                    formData.append('feedbackFile', fileInput.files[0]);
                                }

                                new Promise((resolve, reject) => 
                                {
                                    return $.ajax(
                                    {
                                        type: 'POST',
                                        url: "save-eps-submission-feedback.php",
                                        data: formData,
                                        processData: false,
                                        contentType: false,
                                        success: function (response) 
                                        {
                                            Swal.fire('Saved!', 'Feedback submitted.', 'success');
                                            resolve();
                                        },
                                        error: function (xhr) 
                                        {
                                            reject(new Error(xhr.responseText));
                                        }
                                    });
                                }).catch(error => 
                                {
                                    Swal.showValidationMessage(`Request failed: ${error.message}`);
                                });
                            }
                        });

                        $('.dropify').dropify();
                    }
                });
            });
        </script>

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
	<script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
	<script type="text/javascript" src="dist/js/pages/gauge.js"></script>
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

    onReady(function () {
        show('page', true);
        show('loading', false);
});
</script>
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
    	$(function() {
			$('#example').DataTable(
            {
                "order": [
                    [2, 'asc']
                ],
                "bLengthChange" : false,
                "bFilter": false
            });
		});
    </script>
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- ============================================================== -->
	<script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
	<script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function () 
        {
            $('.dropify').dropify();
        });
    </script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>

    <script>
        $(document).ready(function() 
        {
            tinymce.init(
            {
                selector: "textarea#taskDescription",
                theme: "modern",
                readonly: 1,
                menubar: false,         
                statusbar: false,
                toolbar: false,
                plugins: ["autoresize"],
                autoresize_bottom_margin: 5
            });
        });
    </script>
</body>

</html>