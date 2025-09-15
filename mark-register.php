<?php
include 'load.php';

$sid = isset($_POST['sid']) ? $_POST['sid'] : 0;
$lid = isset($_POST['lid']) ? $_POST['lid'] : 0;
$mark = isset($_POST['mark']) ? $_POST['mark'] : 0;

$cid = $scdb->get_var("SELECT cohortID FROM cohort_sessions WHERE ID = '" . $sid . "';");

$existingRegister = $scdb->get_var("SELECT ID FROM cohort_registers WHERE learnerID = '" . $lid . "' AND sessionID = '" . $sid . "';");
if ($existingRegister >= 1)
{
    $updated = $scdb->query("UPDATE cohort_registers SET mark = '" . $mark . "' WHERE ID = '" . $existingRegister . "';");
}
else
{
    $inserted = $scdb->insert("cohort_registers",
    [
        "cohortID" => $cid,
        "sessionID" => $sid,
        "learnerID" => $lid,
        "mark" => $mark
    ]);
}

function getSessionLength($i)
{
    $hours = floor($i / 4);
    $minutes = ($i % 4) * 15;

    $hourPlural = $hours != 1 ? "s" : "";
    $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
    $minuteText = $minutes > 0 ? " Minutes" : "";
    $hours = $hours != 0 ? $hours : "";
    $minutes = $minutes != 0 ? $minutes : "";

    return $hours . $hourText . $minutes . $minuteText;
}

function getSessionHours($i)
{
    $hours = str_replace(explode("Hour", getSessionLength($i))[0], " ", "");
    return $hours;
}

if ($mark == "Present")
{
    $session = $scdb->get_row("SELECT * FROM cohort_sessions WHERE ID = '" . $sid . "';");
    $cohort = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '" . $session->cohortID . "';");
    $learnerCourse = $scdb->get_row("SELECT * FROM learner_courses WHERE learnerID = '" . $lid . "' AND cohortID = '" . $cohort->ID . "';");
    $EPSCourseID = $scdb->get_var("SELECT courseID FROM learner_eps_courses WHERE ID = '" . $learnerCourse->epsCourseID . "';");

    $inserted = $scdb->insert("off_the_job_learner_answers",
    [
        "leadID" => $learnerCourse->learnerID,
        "courseID" => $EPSCourseID,
        "dateOfTraining" => time(),
        "numberOfHours" => $session->length / 4,
        "typeOfTraining" => "Live Session",
        "evidenceStatus" => "Approved",
        "createDate" => date("Y-m-d H:i:s")
    ]);
}

echo true;