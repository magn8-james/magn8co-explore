<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : NULL;
$learner = $scdb->query("DELETE FROM learner_commercial_courses WHERE courseID = '" . $ccid . "' AND learnerID = " . $id);
header('Location: view-commercial-course.php?ccid=' . $ccid);
?>