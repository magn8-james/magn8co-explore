<?php
include 'load.php';

$learnerCourseID = isset($_POST['lcid']) ? addslashes($_POST['lcid']) : 0;

$learnerCourse = $scdb->get_row("SELECT * FROM learner_courses WHERE ID = '" . $learnerCourseID . "';");
$registers = $scdb->get_results("SELECT * FROM cohort_registers WHERE cohortID = '" . $learnerCourse->cohortID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");

$presentSessions = 0;
$totalGLH = 0;

foreach ($registers as $register) 
{
    if ($register->mark == "Present")
    {
        $length = $scdb->get_var("SELECT length FROM cohort_sessions WHERE ID = '" . $register->sessionID . "';");

        $presentSessions += 1;
        $totalGLH += $length / 4;
    }
}

$inserted = $scdb->insert("timesheets", 
[
    "learnerCourseID" => $learnerCourseID,
    "filePath" => "",
    "totalSessions" => count($registers),
    "presentSessions" => $presentSessions,
    "glh" => $totalGLH,
    "createdAt" => time(),
    "createdBy" => $auid
]);

echo date("jS M Y");