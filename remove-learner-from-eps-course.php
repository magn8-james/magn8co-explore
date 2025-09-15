<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : NULL;
$lcid = isset($_GET['lcid']) ? $_GET['lcid'] : NULL;
$course = $scdb->query("DELETE FROM learner_eps_courses WHERE courseID = '" . $ccid . "' AND learnerID = " . $id);
$modules = $scdb->query("DELETE FROM learner_modules WHERE learnerCourseID = '" . $lcid . "';");

$tasks = $scdb->get_results("SELECT * FROM learner_tasks WHERE learnerCourseID = '" . $lcid . "';");

foreach ($tasks as $task)
{
    $criteriaTasks = $scdb->query("DELETE FROM learner_eps_criteria_tasks WHERE learnerTaskID = '" . $task->ID . "';");
}

$tasks = $scdb->query("DELETE FROM learner_tasks WHERE learnerCourseID = '" . $lcid . "';");

$criteria = $scdb->query("DELETE FROM learner_criteria WHERE learnerCourseID = '" . $lcid . "';");
header('Location: view-eps-course.php?ccid=' . $ccid);
?>