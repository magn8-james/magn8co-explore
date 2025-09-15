<?php
include 'load.php';

$cohortID = isset($_POST['cohortID']) ? addslashes($_POST['cohortID']) : 0;
$taskID = isset($_POST['taskID']) ? addslashes($_POST['taskID']) : 0;

$course = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE cohortID = '" . $cohortID . "';");
$task = $scdb->get_row("SELECT * FROM learner_tasks WHERE learnerCourseID = '" . $course->ID . "' AND taskID = '" . $taskID . "';");

$template = (object)
[
    "type" => $task->deadlineType,
    "subject" => $task->deadlineSubjectID,
    "modifier" => $task->deadlineModifier,
    "deadline" => date("Y-m-d", $task->deadline)
];

echo json_encode($template);