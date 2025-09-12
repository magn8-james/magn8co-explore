<?php
include 'load-learner.php'; 
include '../send-notification-email.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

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
        $statusString = "Pending";
        break;
    case "2":
        $statusString = "Partially Complete";
        break;
    case "3":
        $statusString = "Complete";
        break;
}

$deleted = $scdb->query("DELETE FROM notifications WHERE learnerID = '" . $user->learnerID . "' AND taskID = '" . $_GET['tid'] . "' AND forLearner = 1;");

$sentMessage = false;
if ($_GET['chat'] == 1)
{
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendMessage'] == 'sendMessage')
{
    $body = isset($_POST['messageInput']) ? addslashes($_POST['messageInput']) : "";
    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 1,
        "senderID" => $lid,
        "body" => $body,
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $user->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "1",
        "forLearner" => "0"
    ]);
    sendStaffNotificationEmail($learnerCourse->staffID, $learnerCourse->ID);
    $sentMessage = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitWork'] == 'submitWork')
{
    if ($_FILES['submission']['size'] > 0)
    {
        $filePath = uploadFile($_FILES["submission"], "/learner_eps_work/");
        $filename = isset($_POST['filename']) ? addslashes($_POST['filename']) : "Document";
        $hours = isset($_POST['hours']) ? addslashes($_POST['hours']) : "";
        
        $totalHours = $hours > 0 && $hours < 101 ? $hours + $learnerTask->hoursTaken : $learnerTask->hoursTaken;
		$inserted = $scdb->insert('learner_messages',
        [
            "learnerTask" => $learnerTask->ID, 
            "senderID" => $lid, 
            "fromLearner" => "1",
            "type" => "2",
            "body" => "Work Submitted: " . $filename,
            "timeSent" => time()
        ]);

        $inserted = $scdb->insert('learner_eps_submissions',
        [
            "learnerTaskID" => $learnerTask->ID, 
            "name" => $filename,
            "filepath" => $filePath,
            "fromLearner" => "1",
            "hoursTaken" => $hours,
            "uploadedBy" => $lid, 
            "uploadedAt" => time()
        ]);

        $updated = $scdb->query("UPDATE learner_tasks SET
            hoursTaken = '" . $totalHours . "'
            WHERE ID = '" . $_GET['tid'] . "';"
        );

        $inserted = $scdb->insert("notifications",
        [
            "learnerID" => $user->learnerID,
            "courseID" => $learnerCourse->ID,
            "taskID" => $learnerTask->ID,
            "type" => "2",
            "forLearner" => "0"
        ]);

        sendStaffNotificationEmail($learnerCourse->staffID, $learnerCourse->ID);

        $inserted = $scdb->insert("off_the_job_learner_answers",
        [
            "leadID" => $learnerCourse->learnerID,
            "courseID" => $learnerCourse->courseID,
            "dateOfTraining" => time(),
            "numberOfHours" => $hours,
            "typeOfTraining" => "Submitted Task",
            "evidenceStatus" => "Pending",
            "createDate" => date("Y-m-d H:i:s")
        ]);

        $message = "Successfully uploaded your work to this task!";

		header("Location: task.php?tid=" . $_GET['tid'] . "&cid=" . $_GET['cid'] . "&type=" . $_GET['type'] . "&message=" . $message);
	} 
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['markComplete'] == 'markComplete')
{
    if (isset($_POST['materials']))
    {
        $inserted = $scdb->insert('learner_messages',
        [
            "learnerTask" => $learnerTask->ID, 
            "senderID" => $lid, 
            "fromLearner" => "1",
            "type" => "1",
            "body" => "Marked task as complete.",
            "timeSent" => time()
        ]);

        $updated = $scdb->query("UPDATE learner_tasks SET
            status = '3',
            hoursTaken = '" . $task->time . "'
            WHERE ID = '" . $_GET['tid'] . "';"
        );
    }
    else
    {
        $inserted = $scdb->insert('learner_messages',
        [
            "learnerTask" => $learnerTask->ID, 
            "senderID" => $lid, 
            "fromLearner" => "1",
            "type" => "2",
            "body" => "Marked task as complete.",
            "timeSent" => time()
        ]);

        $updated = $scdb->query("UPDATE learner_tasks SET
            status = '2',
            hoursTaken = '" . $task->time . "'
            WHERE ID = '" . $_GET['tid'] . "';"
        );
    }

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $user->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "2",
        "forLearner" => "0"
    ]);
    sendStaffNotificationEmail($learnerCourse->staffID, $learnerCourse->ID);
    header("Location: task.php?tid=" . $_GET['tid'] . "&cid=" . $_GET['cid'] . "&type=" . $_GET['type']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['makeBooking'] == "makeBooking")
{
    $time = strtotime($_POST['meetingDate']) + strtotime($_POST['meetingTime']) - strtotime("today midnight");
    $inserted = $scdb->insert("learner_task_bookings",
    [
        "taskID" => $learnerTask->ID,
        "fromLearner" => 1,
        "type" => $_POST['meetingType'],
        "time" => $time,
        "status" => 0
    ]);

    $inserted = $scdb->insert("learner_messages",
    [
        "learnerTask" => $learnerTask->ID,
        "fromLearner" => 1,
        "senderID" => $lid,
        "body" => "Scheduled a meeting.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "5",
        "forLearner" => "0"
    ]);
    sendStaffNotificationEmail($learnerCourse->staffID, $learnerCourse->ID);

    $updated = $scdb->query("UPDATE learner_tasks SET
        status = '2',
        hoursTaken = '" . $task->time . "'
        WHERE ID = '" . $_GET['tid'] . "';"
    );
    header("Location: task.php?tid=" . $_GET['tid'] . "&cid=" . $_GET['cid'] . "&type=" . $_GET['type']);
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
        "fromLearner" => 1,
        "senderID" => $lid,
        "body" => "Cancelled a meeting.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "6",
        "forLearner" => "0"
    ]);
    sendStaffNotificationEmail($learnerCourse->staffID, $learnerCourse->ID);

    $updated = $scdb->query("UPDATE learner_tasks SET
        status = '1',
        hoursTaken = '" . $task->time . "'
        WHERE ID = '" . $_GET['tid'] . "';"
    );
    header("Location: task.php?tid=" . $_GET['tid'] . "&cid=" . $_GET['cid'] . "&type=" . $_GET['type']);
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
        "fromLearner" => 1,
        "senderID" => $lid,
        "body" => "Confirmed a meeting.",
        "timeSent" => time()
    ]);

    $inserted = $scdb->insert("notifications",
    [
        "learnerID" => $learnerCourse->learnerID,
        "courseID" => $learnerCourse->ID,
        "taskID" => $learnerTask->ID,
        "type" => "7",
        "forLearner" => "0"
    ]);
    sendStaffNotificationEmail($learnerCourse->staffID, $learnerCourse->ID);
    header("Location: task.php?tid=" . $_GET['tid'] . "&cid=" . $_GET['cid'] . "&type=" . $_GET['type']);
}

$message = isset($_GET['message']) ? $_GET['message'] : "";

$learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $_GET['tid'] . "';");

if ($_GET['type'] == "0")
{
    $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
}
else
{
    $task = $scdb->get_row("SELECT * FROM eps_custom_tasks WHERE ID = '" .  $learnerTask->taskID . "';");
}

$knowledgeCheck = $scdb->get_var("SELECT COUNT(q.ID) FROM eps_knowledge_checks c LEFT JOIN eps_knowledge_questions q ON c.ID = q.checkID WHERE c.taskID = '" . $task->ID . "' AND c.active = 1 AND q.active = '1';");
if ($knowledgeCheck > 0)
{
    $knowledgeCheckID = $scdb->get_var("SELECT ID FROM eps_knowledge_checks WHERE taskID = '" . $task->ID . "';");
    $answeredQuestions = $scdb->get_var("SELECT COUNT(*) FROM eps_knowledge_questions q LEFT JOIN learner_eps_knowledge_answers a ON a.questionID = q.ID WHERE q.checkID = '" . $knowledgeCheckID . "' AND q.active = '1' AND a.learnerID = '" . $learnerTask->learnerID . "' AND a.ID IS NOT NULL;");
}

$knowledgeText = "";
if ($knowledgeCheck == 0)
{
    $knowledgeText = "None";
}
else if ($learnerTask->status != 3 && $learnerTask->status != 2)
{
    $knowledgeText = "Complete task before taking";
}
else if ($answeredQuestions == 0)
{
    $knowledgeText = "Not started";
}
else if ($answeredQuestions != $knowledgeCheck)
{
    $knowledgeText = "In Progress";
}
else
{
    $knowledgeText = "Complete";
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
    <link href="dist/css/custom.css" rel="stylesheet" type="text/css"/>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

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
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $task->name);
                    close_breadcrumbs();
                ?>

				<div class="row mt-3">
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
                                else if (in_array($task->type, [7]))
                                {
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#markResources" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Review Resources</span></a></li>
                            <?php
                                }
                            ?>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#materials" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Resources</span></a></li>
                            <?php
                                if ($knowledgeCheck > 0)
                                {
                            ?>
                                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#knowledgeCheck" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Knowledge Check</span></a></li>
                            <?php
                                }
                            ?>
                        </ul>

                        <div class="tab-content mt-2">
                            <!-- DETAILS -->
                            <div class="tab-pane active" id="details" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="section_title">Task Details</h4>
                                        <hr class="mt-2 mb-0">
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Task Name:</strong></div>
                                            <div class="col-8 text-right"><?= $task->name; ?></div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Task Deadline:</strong></div>
                                            <div class="col-8 text-right"><?= getTaskDeadline($learnerTask->ID) ?: "None"; ?></div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Estimate Length:</strong></div>
                                            <div class="col-8 text-right"><?= $task->time . " hours"; ?></div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Time Spent:</strong></div>
                                            <div class="col-8 text-right"><?= $learnerTask->hoursTaken . " hours"; ?></div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Knowledge Check:</strong></div>
                                            <div class="col-8 text-right"><?= $knowledgeText; ?></div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4"><strong>Status:</strong></div>
                                            <div class="col-8 text-right"><?= $statusString; ?></div>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                </div>
                            </div>

                            <!-- Submissions -->
                            <div class="tab-pane" id="submissions" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" enctype="multipart/form-data">
                                            <h4 class="card-title section_title">Submit Task</h4>
                                            <div class="mt-2 mb-2 more_bg <?= $message != '' ? null : 'hidden'; ?>">
                                                <?= $message; ?>
                                            </div>
                                            <input type="file" name="submission" class="form-control dropify">
                                            <div class="form-group row mb-0">
                                                <div class="col-sm-12">
                                                    <label for="filename" class="col-sm-12 control-label mt-2 mb-0">File Name</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                                        <input type="text" name="filename" class="form-control" placeholder="File Name" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <label for="filename" class="col-sm-12 control-label mt-2 mb-0">Hours spent on task</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                                        <input type="number" name="hours" class="form-control" min="0" max="100" placeholder="Hours" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" name="submitWork" value="submitWork" class="btn btn-md btn-info mr-2">Submit Task</button>
                                        </form>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">My Submissions</h4>
                                        <hr class="my-0">
                                        <p class="my-2">Click a submission to view your work, mark, and any feedback.</p>
                                        <hr class="my-0">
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
                                                    <strong class="col-6" style="color: #4444AA; text-decoration: underline;"><?= $submission->name; ?></strong>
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

                            <!-- Content -->
                            <div class="tab-pane" id="content" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Video</h4>
                                        <?php
                                            if ($task->videoType == "1")
                                            {
                                        ?>
                                                <iframe src="https://www.youtube.com/embed/<?= $task->vimeoID; ?>" style="width: 100%; aspect-ratio: 16/9;" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                                        <?php
                                            }
                                            else if ($task->videoType == "2")
                                            {
                                        ?>
                                                <iframe src="https://player.vimeo.com/video/<?= $task->vimeoID; ?>?quality=720p" style="width: 100%; aspect-ratio: 16/9;" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                                        <?php
                                            }
                                        ?>
                                        <hr>
                                        <div class="row justify-content-between mx-0">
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
                                                    <form method="post">
                                                        <button type="submit" class="btn px-2 moduleStatus ml-1" name="markComplete" value="markComplete" title="Mark Complete"> Mark Complete </button>
                                                    </form>
                                            <?php
                                                }
                                            ?>
                                        </div>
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
                                        
                                        <div class="<?= $isBooked == 0 ? null : "hidden"; ?>" id="newForm">
                                            <h4 class="card-title section_title">Schedule <?= $task->type == "4" ? "Observation" : "Discussion"; ?></h4>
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
                                                <button type="submit" name="makeBooking" value="makeBooking" class="btn btn-md btn-info mt-3">Book <?= $task->type == "4" ? "Observation" : "Discussion"; ?></button>
                                            </form>
                                        </div>
                                        <div class="<?= $isBooked == 0 ? "hidden" : null; ?>" id="existing">
                                            <h4 class="card-title section_title"><?= $task->type == "4" ? "Observation" : "Discussion"; ?> Details</h4>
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
                                                    <h5><strong><?= $booking->type == "1" ? "Face to Face" : "Virtual"; ?></strong> | <?= date("jS F \a\\t H:i", $booking->time); ?></h5>
                                                    <p class="mb-1"><strong>Status: </strong> <?= $bookingStatus; ?></p>
                                                    <?php
                                                        if ($booking->fromLearner == 2 && $booking->status == 0)
                                                        {
                                                    ?>
                                                            <form method="post">
                                                                <input type="text" name="ltbID" value="<?= $booking->ID; ?>" class="hidden" hidden>
                                                                <button type="submit" name="confirmBooking" value="confirmBooking" class="btn btn-md btn-info mb-2">Confirm Booking</button>
                                                            </form>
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
                                                                <input type="text" name="ltbID" value="<?= $booking->ID; ?>" class="hidden" hidden>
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
                                                            <p><strong>Reason: </strong><?= $booking->cancelReason; ?></p>
                                                    <?php
                                                        }
                                                    ?>
                                            <?php
                                                }
                                            ?>
                                            <button type="button" id="showNew" class="btn btn-md btn-info <?= $cancelCheck ? null : "hidden"; ?>">Book <?= $task->type == "4" ? "Observation" : "Discussion"; ?></button>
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
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>New Attempt:</strong></div>
                                            <div class="col-4"></div>
                                            <div class="col-4">
                                                <a href="take-eps-learner-task-questionnaire.php?ltid=<?= $learnerTask->ID; ?>&cid=<?= $learnerCourse->ID; ?>&type=<?= $_GET['type']; ?>"><button type="button" class="btn btn-block btn-success">Begin</button></a>
                                            </div>
                                        </div>
                                        <hr class="my-0">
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
                                                                $remaining = $scdb->get_var("SELECT COUNT(*) FROM eps_task_questions WHERE taskID = '" . $learnerTask->taskID . "' AND active = 1;");

                                                                echo ($remaining - $answers) . " Remaining";
                                                            }
                                                            else
                                                            {
                                                                $correct = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_task_questionnaire_answers WHERE questionnaireID = '" . $attempt->ID . "' AND mark = 1;");
                                                                $percent = round(($correct / $answers) * 100, 2);
                                                                echo $correct . " / " . $answers . " (" . $percent . "%)";
                                                            }
                                                        ?>
                                                    </div>
                                                    <div class="col-4">
                                                        <?php
                                                            if ($attempt->status == 1)
                                                            {
                                                        ?>
                                                                <a href="take-eps-learner-task-questionnaire.php?ltid=<?= $learnerTask->ID; ?>&qid=<?= $attempt->ID; ?>&cid=<?= $learnerCourse->ID; ?>&type=<?= $_GET['type']; ?>"><button type="button" class="btn btn-block btn-success">Continue</button></a>
                                                        <?php
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <!-- <a href="view-eps-learner-task-questionnaire.php?ltid=<?= $learnerTask->ID; ?>&qid=<?= $attempt->ID; ?>&cid=<?= $learnerCourse->ID; ?>&type=<?= $_GET['type']; ?>"><button type="button" class="btn btn-block btn-info">Results</button></a> -->
                                                                Completed
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Mark Resources -->
                            <div class="tab-pane" id="markResources" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Submit task</h4>
                                        <p>Click the button below to confirm you have viewed the task materials. You will be able to come back and view them at any time.</p>
                                        <form method="post">
                                            <input type="text" name="materials" value="1" hidden class="hidden">
                                            <button type="submit" class="btn btn-md btn-info" name="markComplete" value="markComplete" title="Submit Task">Submit Task</button>
                                        </form>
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
                                                    <a href="../uploaded_docs/<?= $material->path; ?>" target="_blank">
                                                        <div class="notification mt-2">
                                                            <div class="moduleTitle"><?= $material->name; ?></div>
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
                            
                            <!-- Content -->
                            <div class="tab-pane" id="knowledgeCheck" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Knowledge Check</h4>
                                        <hr class="mt-2 mb-0">
                                        <?php
                                            if ($learnerTask->status < 2)
                                            {
                                        ?>
                                                <div class="text-center py-2">Complete this task before taking the knowledge check.</div>
                                        <?php
                                            }
                                            else if ($knowledgeCheck == $answeredQuestions)
                                            {
                                        ?>
                                                <div class="text-center py-2">This knowledge check has been completed.</div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Retake:</strong></div>
                                                    <div class="col-8">
                                                        <a href="knowledge-check.php?ltid=<?= $learnerTask->ID; ?>&cid=<?= $_GET['cid']; ?>&type=<?= $_GET['type']; ?>&retake=true"><button type="button" class="btn btn-block btn-success">Retake Knowledge Check</button></a>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }
                                            else
                                            {
                                        ?>
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Begin:</strong></div>
                                                    <div class="col-8">
                                                        <a href="knowledge-check.php?ltid=<?= $learnerTask->ID; ?>&cid=<?= $_GET['cid']; ?>&type=<?= $_GET['type']; ?>"><button type="button" class="btn btn-block btn-success">Take Knowledge Check</button></a>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                        <?php
                                            }
                                        ?>
                                        <hr class="my-0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-8">
                        <div class="card <?= $sentMessage ? "hidden" : null; ?>" id="description">
                            <div class="card-body">
                                <h4 class="card-title section_title">Task Description</h4>
                                <textarea name="taskDescription" id="taskDescription"><?= $task->taskDescription; ?></textarea>
                            </div>
                        </div>
                        <div class="card <?= !$sentMessage ? "hidden" : null; ?>" id="chat">
                            <div class="card-body">
                                <h4 class="card-title section_title">Chat</h4>
                                <div class="messageArea">
                                    <?php
                                        $messages = $scdb->get_results("SELECT * FROM learner_messages WHERE learnerTask = '" . $learnerTask->ID . "' AND secret = '0' ORDER BY ID DESC;");
                                        foreach ($messages as $message)
                                        {
                                            $datetime = gmdate("jS F H:i", $message->timeSent);
                                            if ($message->fromLearner == 1)
                                            {
                                                $senderName = "Me";
                                            }
                                            else
                                            {
                                                $staffName = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $message->senderID . "';");
                                                $senderName = $staffName->firstName . " " . $staffName->lastName;
                                            }
                                    ?>
                                            <div class="messageRow">
                                                <div class="message <?= $message->fromLearner == "1" ? "outbound" : null; ?>">
                                                    <div class="messageTitle"><?= $senderName ?></div>
                                                    <div class="messageBody"><?= $message->body ?></div>
                                                    <div class="messageDate"><?= $datetime; ?></div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                                <form class="row messageActionBar" method="post">
                                    <textarea class="messageInput" name="messageInput" placeholder="Send Message..." autofocus="autofocus" required></textarea>
                                    <button type="submit" name="sendMessage" value="sendMessage" class="btn btn-info btn-lg waves-effect waves-light messageSend"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                                </form>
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
                    url: '../get-eps-submission.php',
                    dataType: 'json',
                    data: 
                    {
                        submissionID: submissionID,
                        location: "Learner"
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
                                        <a href="#" class="viewSubmissionFile" data-path="${response.filepath}"><i class="fas fa-lg fa-search"></i></a>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 d-flex"><strong>Submission Status:</strong></div>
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
                                        ${response.feedback}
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
                            `,
                            width: '50%',
                            showCloseButton: true,
                            showConfirmButton: false,
                            focusConfirm: false,
                            customClass: 
                            {
                                popup: 'swal2-custom-iframe'
                            }
                        });

                        $('.dropify').dropify();
                    }
                });
            });
            
            $(document).on("click", ".viewFile", function() {
                let filepath = $(this).data("path");

                $.ajax({
                    type: 'POST',
                    url: '../create-file-pointer.php',
                    data: {
                        filepath: filepath
                    },
                    success: function(code) {
                        $(location).attr('href', "../file-viewer.php?id=" + code);
                    }
                });
            });
            
            $(document).on("click", ".viewSubmissionFile", function() {
                let filepath = $(this).data("path");

                $.ajax({
                    type: 'POST',
                    url: '../create-file-pointer.php',
                    data: {
                        filepath: filepath
                    },
                    success: function(code) {
                        window.open("../file-viewer.php?id=" + code, "_blank");
                    }
                });
            });
        </script>

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
    </div>
    
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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