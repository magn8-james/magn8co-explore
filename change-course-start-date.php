<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : "";
$startDate = isset($_POST['startDate']) ? addslashes($_POST['startDate']) : "";

$startDate = strtotime($startDate);

$updated = $scdb->query(
    "UPDATE learner_eps_courses SET
    start_date = '" . $startDate . "'
    WHERE ID = '" . $courseID . "';"
);

echo true;