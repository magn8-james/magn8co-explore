<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : NULL;
$learner = $scdb->query("DELETE FROM learner_custom_courses WHERE courseID = '" . $ccid . "' AND learnerID = " . $id);
header('Location: view-custom-course.php?ccid=' . $ccid);
?>