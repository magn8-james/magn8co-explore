<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : "";
$endDate = isset($_POST['endDate']) ? addslashes($_POST['endDate']) : "";

$endDate = strtotime($endDate);

$updated = $scdb->query(
    "UPDATE learner_eps_courses SET
    actualEndDate = '" . $endDate . "'
    WHERE ID = '" . $courseID . "';"
);

echo true;