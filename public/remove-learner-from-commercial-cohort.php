<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$cid = isset($_GET['cid']) ? $_GET['cid'] : NULL;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : NULL;
$learner = $scdb->query("DELETE FROM learner_commercial_courses WHERE cohortID = '" . $cid . "' AND learnerID = " . $id);
header('Location: view-commercial-cohort.php?cid=' . $cid . '&ccid=' . $ccid);
?>