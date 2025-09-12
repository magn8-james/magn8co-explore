<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : "";
$statusID = isset($_POST['statusID']) ? addslashes($_POST['statusID']) : "";

$updated = $scdb->query(
    "UPDATE learner_eps_courses SET
    status = '" . $statusID . "'
    WHERE ID = '" . $courseID . "';"
);

echo true;