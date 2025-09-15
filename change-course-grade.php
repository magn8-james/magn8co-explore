<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : "";
$gradeID = isset($_POST['gradeID']) ? addslashes($_POST['gradeID']) : "";

$updated = $scdb->query(
    "UPDATE learner_eps_courses SET
    workingGrade = '" . $gradeID . "'
    WHERE ID = '" . $courseID . "';"
);

echo true;