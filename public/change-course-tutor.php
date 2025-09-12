<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : "";
$tutorID = isset($_POST['tutorID']) ? addslashes($_POST['tutorID']) : "";
$updated = $scdb->query(
    "UPDATE learner_eps_courses SET
    staffID = '" . $tutorID . "'
    WHERE ID = '" . $courseID . "';"
);

echo true;