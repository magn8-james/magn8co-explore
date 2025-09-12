<?php
include 'load.php';

$cohortID = isset($_GET['cohortID']) ? intval($_GET['cohortID']) : 0;
$courseID = isset($_GET['courseID']) ? intval($_GET['courseID']) : 0;

if ($cohortID) 
{
    $scdb->query("UPDATE eps_course_cohorts SET active = 0 WHERE ID = '" . $cohortID . "';");
}

header("Location: view-eps-course.php?ccid=" . $courseID);