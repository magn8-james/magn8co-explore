<?php
include 'load.php';

$timesheetID = isset($_POST['tid']) ? addslashes($_POST['tid']) : 0;

$timesheet = $scdb->get_row("SELECT * FROM timesheets WHERE ID = '" . $timesheetID . "';");

if ($timesheet->status != 2)
{
    $learnerCourse = $scdb->get_row("SELECT * FROM learner_courses WHERE ID = '" . $timesheet->learnerCourseID . "';");

    $signature = $scdb->get_row("SELECT * FROM onboarding_signature WHERE leadID = '" . $learnerCourse->learnerID . "';");

    if (is_object($signature) && $signature->learnerSignature != "")
    {
        $updated = $scdb->query("UPDATE timesheets SET status = '2', completedAt = '" . time() . "', learnerSignature = '" . $signature->learnerSignature . "' WHERE ID = '" . $timesheetID . "';");
    }

    echo date("jS M Y");
}
else
{
    echo "Unchanged";
}