<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$cid = isset($_GET['cid']) ? $_GET['cid'] : NULL;
$learner = $scdb->query("UPDATE learner_courses SET active = 1 WHERE cohortID = '" . $cid . "' AND learnerID = " . $id);
header('Location: view-cohort.php?cid=' . $cid);
