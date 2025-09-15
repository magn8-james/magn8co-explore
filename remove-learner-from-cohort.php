<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$cid = isset($_GET['cid']) ? $_GET['cid'] : NULL;
$learnerView = $_GET['learnerView'] ? $_GET['learnerView'] : NULL;


$learner = $scdb->query("DELETE FROM learner_courses WHERE cohortID = '" . $cid . "' AND learnerID = " . $id);

$cohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $cid . "';");

$inserted = $scdb->insert('learner_history', 
[
    'leadID' => $id,
    'action' => 'Removed from cohort: ' . $cohortNumber,
    'userID' => $auid
]);


if ($learnerView == "Yes") {
    header('Location: get-learner.php?id=' . $id);
} else {
    header('Location: view-cohort.php?cid=' . $cid);
}
