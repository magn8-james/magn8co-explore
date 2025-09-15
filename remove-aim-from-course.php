<?php
include 'load.php';
$courseID = isset($_GET['courseID']) ? $_GET['courseID'] : NULL;
$aimID = isset($_GET['aimID']) ? $_GET['aimID'] : NULL;
$courseAimCount = $scdb->get_var("SELECT COUNT(*) FROM course_aims WHERE courseID = '".$courseID."'");
$courseAim = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '".$courseID."' AND aimID = '".$aimID."'", ARRAY_A)[0];
$getCohort = $scdb->get_results("SELECT * from course_cohorts WHERE courseID = '".$courseID."'");

if ($courseAimCount == 1) {
    echo '<script>alert("You cannot have an aimless course."); history.back();</script>';
    header('Location: edit-course.php?tcid=' . $courseID);
} else { 
    $deleted = $scdb->query("DELETE FROM course_aims WHERE ID = '".$courseAim['ID']."'");
    foreach ($getCohort as $cohort){
        $deleteFromCohort = $scdb->query("DELETE FROM cohort_aims WHERE cohortID = '".$cohort->ID."' AND aimID = '".$aimID."'");
    }
    header('Location: edit-course.php?tcid=' . $courseID);
}
